<?php
namespace dcsol\usersubscriptions\event;

use Symfony\Component\EventDispatcher\EventSubscriberInterface;

class listener implements EventSubscriberInterface
{
	private $db;
	private $auth;
	private $user;
	private $log;
	private $request;
	private $php_ext;

	public function __construct($db, $auth, $user, $log, $request, $php_ext)
	{
		$this->db = $db;
		$this->auth = $auth;
		$this->user = $user;
		$this->log = $log;
		$this->request = $request;
		$this->php_ext = $php_ext;
	}

	static public function getSubscribedEvents()
	{
		return array(
			'core.acp_users_overview_before' => 'handle_subscription_action',
			'core.acp_users_display_overview' => 'prepare_overview',
			'core.get_logs_modify_entry_data' => 'format_subscription_log',
		);
	}

	public function format_subscription_log($event)
	{
		$row = $event['row'];

		if ($row['log_operation'] !== 'LOG_MDUS_UNSUBSCRIBE')
		{
			return;
		}

		$this->user->add_lang_ext('dcsol/usersubscriptions', 'acp');

		$entry = $event['log_entry_data'];
		$entry['action'] = 'LOG_MDUS_UNSUBSCRIBE';
		$event['log_entry_data'] = $entry;
	}

	public function prepare_overview($event)
	{
		if (!$this->auth->acl_get('a_user'))
		{
			return;
		}

		$this->user->add_lang_ext('dcsol/usersubscriptions', 'acp');

		$user_row = $event['user_row'];
		$uid = (int) $user_row['user_id'];

		global $template;

		$template->assign_vars(array(
			'MDUS_TOPIC_COUNT' => $this->count_rows(TOPICS_WATCH_TABLE, $uid),
			'MDUS_FORUM_COUNT' => $this->count_rows(FORUMS_WATCH_TABLE, $uid),
		));
	}

	public function handle_subscription_action($event)
	{
		$action = $event['action'];
		if (!in_array($action, array('mdus_topics', 'mdus_forums', 'mdus_both'), true))
		{
			return;
		}

		$this->user->add_lang_ext('dcsol/usersubscriptions', 'acp');
		if (!$this->auth->acl_get('a_user'))
		{
			trigger_error($this->user->lang['NO_AUTH_OPERATION'], E_USER_WARNING);
		}

		$target = $event['user_row'];
		$uid = (int) $target['user_id'];
		if ($uid === (int) ANONYMOUS)
		{
			trigger_error($this->user->lang['MDUS_INVALID_USER'], E_USER_WARNING);
		}

		// Match phpBB's founder protection on the server, not just in the template.
		if ($target['user_type'] == USER_FOUNDER && $this->user->data['user_type'] != USER_FOUNDER)
		{
			trigger_error($this->user->lang['NOT_MANAGE_FOUNDER'], E_USER_WARNING);
		}

		// phpBB's confirmation form has its own confirmation token. Validate
		// the ACP form key on the original request, before presenting it.
		// Only process an explicit POST. On the first submission, validate the
		// ACP form token; on confirmation, phpBB validates its own confirm token.
		$confirmed = confirm_box(true);

		// Return to the user overview when the administrator cancels.
		if ($this->request->is_set_post('cancel'))
		{
			$return_url = append_sid(
				'./index.' . $this->php_ext,
				'i=acp_users&mode=overview&u=' . $uid
			);
			redirect($return_url);
		}

		if (!$event['submit'] || !$this->request->is_set_post('update'))
		{
			trigger_error($this->user->lang['FORM_INVALID'], E_USER_WARNING);
		}

		if (!$this->request->is_set_post('confirm') && !check_form_key('acp_users'))
		{
			trigger_error($this->user->lang['FORM_INVALID'], E_USER_WARNING);
		}

		$topics = ($action !== 'mdus_forums');
		$forums = ($action !== 'mdus_topics');
		$topic_count = $topics ? $this->count_rows(TOPICS_WATCH_TABLE, $uid) : 0;
		$forum_count = $forums ? $this->count_rows(FORUMS_WATCH_TABLE, $uid) : 0;

		$return_url = append_sid(
			'./index.' . $this->php_ext,
			'i=acp_users&mode=overview&u=' . $uid
		);

		if ($topic_count === 0 && $forum_count === 0)
		{
			trigger_error($this->user->lang['MDUS_NOTHING_TO_REMOVE'] . adm_back_link($return_url));
		}

		if (!$confirmed)
		{
			// confirm_box() renders a confirmation page and terminates the request.
			// Keep the target and action in hidden fields for the confirmed POST.
			confirm_box(false, sprintf($this->user->lang['MDUS_CONFIRM'],
				$target['username'], $topic_count, $forum_count), build_hidden_fields(array(
					'u' => $uid,
					'i' => $this->request->variable('i', ''),
					'mode' => 'overview',
					'action' => $action,
					'update' => 1,
				)));
			return;
		}

		// Confirmation has succeeded. Only the watch tables are modified.
		$this->db->sql_transaction('begin');
		if ($topics)
		{
			$topic_count = $this->delete_rows(TOPICS_WATCH_TABLE, $uid);
		}
		if ($forums)
		{
			$forum_count = $this->delete_rows(FORUMS_WATCH_TABLE, $uid);
		}
		$this->db->sql_transaction('commit');

		if ($topic_count === 0 && $forum_count === 0)
		{
			trigger_error($this->user->lang['MDUS_NOTHING_TO_REMOVE'] . adm_back_link($return_url));
		}

		$this->log->add('admin', $this->user->data['user_id'], $this->user->ip,
			'LOG_MDUS_UNSUBSCRIBE', false, array($target['username'], $topic_count, $forum_count));

		trigger_error(sprintf($this->user->lang['MDUS_DONE'],
			$target['username'], $topic_count, $forum_count) .
			adm_back_link($return_url));
	}

	private function count_rows($table, $uid)
	{
		$result = $this->db->sql_query('SELECT COUNT(*) AS total FROM ' . $table .
			' WHERE user_id = ' . (int) $uid);
		$count = (int) $this->db->sql_fetchfield('total');
		$this->db->sql_freeresult($result);
		return $count;
	}

	private function delete_rows($table, $uid)
	{
		$this->db->sql_query('DELETE FROM ' . $table . ' WHERE user_id = ' . (int) $uid);
		return (int) $this->db->sql_affectedrows();
	}
}
