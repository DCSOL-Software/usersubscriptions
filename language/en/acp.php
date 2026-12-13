<?php
if (!defined('IN_PHPBB'))
{
	exit;
}

$lang = array_merge($lang, array(
	'MDUS_TITLE' => 'User subscriptions',
	'MDUS_TOPIC_LABEL' => 'Topics:',
	'MDUS_FORUM_LABEL' => 'Forums:',
	'MDUS_TOPICS' => 'Unsubscribe from all topics',
	'MDUS_FORUMS' => 'Unsubscribe from all forums',
	'MDUS_BOTH' => 'Unsubscribe from both topics and forums',
	'USER_ADMIN_MDUS_TOPICS' => 'Unsubscribe from all topics',
	'USER_ADMIN_MDUS_FORUMS' => 'Unsubscribe from all forums',
	'USER_ADMIN_MDUS_BOTH' => 'Unsubscribe from both topics and forums',
	'MDUS_CONFIRM' => 'Unsubscribe %s from %d topic(s) and %d forum(s)?',
	'MDUS_DONE' => 'Removed subscriptions for %s: %d topic(s), %d forum(s).',
	'MDUS_NO_SUBSCRIPTIONS' => 'This user has no subscriptions.',
	'MDUS_NOTHING_TO_REMOVE' => 'There are no subscriptions to remove for the selected option.',
	'MDUS_INVALID_USER' => 'Invalid subscription target.',
	'LOG_MDUS_UNSUBSCRIBE' => '<strong>Removed user subscriptions</strong><br />» %s (topics: %d; forums: %d)',
));
