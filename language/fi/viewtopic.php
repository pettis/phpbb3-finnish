<?php
/**
*
* This file is part of the Finnish language pack
*
* @copyright (c) phpBB Suomi <https://www.phpbbsuomi.com>
* @license GNU General Public License, version 2 (GPL-2.0)
*
*/

/**
* DO NOT CHANGE
*/
if (!defined('IN_PHPBB'))
{
	exit;
}

if (empty($lang) || !is_array($lang))
{
	$lang = array();
}

// DEVELOPERS PLEASE NOTE
//
// All language files should use UTF-8 as their encoding and the files must not contain a BOM.
//
// Placeholders can now contain order information, e.g. instead of
// 'Page %s of %s' you can (and should) write 'Page %1$s of %2$s', this allows
// translators to re-order the output of data while ensuring it remains correct
//
// You do not need this where single placeholders are used, e.g. 'Message %d' is fine
// equally where a string contains only two placeholders which are used to wrap text
// in a url you again do not need to specify an order e.g., 'Click %sHERE%s' is fine

$lang = array_merge($lang, array(
	'APPROVE'								=> 'Hyväksy',
	'ATTACHMENT'						=> 'Liitetiedosto',
	'ATTACHMENT_FUNCTIONALITY_DISABLED'	=> 'Liitetiedostot on poistettu käytöstä.',

	'BOOKMARK_ADDED'		=> 'Viestiketju on lisätty kirjanmerkkeihin.',
	'BOOKMARK_ERR'			=> 'Viestiketjun lisääminen kirjanmerkkeihin epäonnistui. Yritä uudelleen.',
	'BOOKMARK_REMOVED'		=> 'Viestiketju on poistettu kirjanmerkeistä.',
	'BOOKMARK_TOPIC'		=> 'Lisää viestiketju kirjanmerkkeihin',
	'BOOKMARK_TOPIC_REMOVE'	=> 'Poista kirjanmerkeistä',
	'BUMPED_BY'				=> 'Viimeksi tönäissyt %1$s, %2$s.',
	'BUMP_TOPIC'			=> 'Tönäise viestiketjua',

	'DELETE_TOPIC'			=> 'Poista viestiketju',
	'DELETED_INFORMATION'	=> 'Poistanut %1$s, %2$s',
	'DISAPPROVE'					=> 'Hylkää',
	'DOWNLOAD_NOTICE'		=> 'Sinulla ei ole tarvittavia oikeuksia nähdä tämän viestin liitetiedostoja.',

	'EDITED_TIMES_TOTAL'	=> array(
		1	=> 'Viimeksi muokannut %2$s, %3$s. Yhteensä muokattu %1$d kerran.',
		2	=> 'Viimeksi muokannut %2$s, %3$s. Yhteensä muokattu %1$d kertaa.',
	),
	'EMAIL_TOPIC'			=> 'Lähetä viestiketju sähköpostitse',
	'ERROR_NO_ATTACHMENT'	=> 'Valitsemaasi liitetiedostoa ei ole enää olemassa.',

	'FILE_NOT_FOUND_404'	=> 'Tiedostoa <strong>%s</strong> ei ole.',
	'FORK_TOPIC'			=> 'Kopioi viestiketju',
	'FULL_EDITOR'			=> 'Täysi muokkain ja esikatselu',

	'LINKAGE_FORBIDDEN'		=> 'Sinulla ei ole oikeuksia nähdä, ladata tai linkittää tältä sivulta.',
	'LOGIN_NOTIFY_TOPIC'	=> 'Sinulle on ilmoitettu tästä viestiketjusta. Kirjaudu sisään nähdäksesi sen.',
	'LOGIN_VIEWTOPIC'		=> 'Keskustelufoorumi edellyttää, että olet rekisteröitynyt ja kirjautunut sisään nähdäksesi tämän viestiketjun.',

	'MAKE_ANNOUNCE'				=> 'Muuta tiedotteeksi',
	'MAKE_GLOBAL'				=> 'Muuta yleistiedotteeksi',
	'MAKE_NORMAL'				=> 'Muuta tavalliseksi viestiketjuksi',
	'MAKE_STICKY'				=> 'Muuta kiinnitetyksi',
	'MAX_OPTIONS_SELECT'		=> array(
		1	=> 'Voit valita <strong>%d</strong> vaihtoehdon',
		2	=> 'Voit valita enintään <strong>%d</strong> vaihtoehtoa',
	),
	'MISSING_INLINE_ATTACHMENT'	=> 'Liitetiedosto <strong>%s</strong> ei ole enää saatavilla',
	'MOVE_TOPIC'				=> 'Siirrä viestiketju',

	'NO_ATTACHMENT_SELECTED'=> 'Et ole valinnut yhtäkään liitetiedostoa nähtäväksi tai ladattavaksi.',
	'NO_NEWER_TOPICS'		=> 'Tällä alueella ei ole uudempia viestiketjuja.',
	'NO_OLDER_TOPICS'		=> 'Tällä alueella ei ole vanhempia viestiketjuja.',
	'NO_UNREAD_POSTS'		=> 'Tässä viestiketjussa ei ole uusia lukemattomia viestejä.',
	'NO_VOTE_OPTION'		=> 'Valitse vaihtoehto, kun äänestät.',
	'NO_VOTES'				=> 'Ei ääniä',
	'NO_AUTH_PRINT_TOPIC'	=> 'Sinulla ei ole oikeutta tulostaa viestiketjuja.',

	'POLL_ENDED_AT'			=> 'Äänestys päättyi %s',
	'POLL_RUN_TILL'			=> 'Äänestys on voimassa %s asti',
	'POLL_VOTED_OPTION'		=> 'Äänestit tätä vaihtoehtoa',
	'POST_DELETED_RESTORE'	=> 'Tämä viesti on poistettu. Se voidaan palauttaa.',
	'PRINT_TOPIC'			=> 'Tulostusnäkymä',

	'QUICK_MOD'				=> 'Valvojan työkalut',
	'QUICKREPLY'			=> 'Pikavastaus',

	'REPLY_TO_TOPIC'		=> 'Vastaa viestiketjuun',
	'RESTORE'				=> 'Palauta',
	'RESTORE_TOPIC'			=> 'Palauta viestiketju',
	'RETURN_POST'			=> '%sPalaa viestiin%s',

	'SUBMIT_VOTE'			=> 'Äänestä',

	'TOPIC_TOOLS'			=> 'Viestiketjun työkalut',
	'TOTAL_VOTES'			=> 'Ääniä yhteensä',

	'UNLOCK_TOPIC'			=> 'Poista viestiketjun lukitus',

	'VIEW_INFO'				=> 'Viestin tiedot',
	'VIEW_NEXT_TOPIC'		=> 'Seuraava viestiketju',
	'VIEW_PREVIOUS_TOPIC'	=> 'Edellinen viestiketju',
	'VIEW_QUOTED_POST'		=> 'Näytä lainattu viesti',
	'VIEW_RESULTS'			=> 'Näytä tulokset',
	'VIEW_TOPIC_POSTS'		=> array(
		1	=> '%d viesti',
		2	=> '%d viestiä',
	),
	'VIEW_UNREAD_POST'		=> 'Ensimmäinen lukematon viesti',
	'VOTE_ALREADY_CAST'		=> 'Olet jo äänestänyt tässä äänestyksessä.',
	'VOTE_SUBMITTED'		=> 'Äänestyksesi on kirjattu.',
	'VOTE_CONVERTED'		=> 'Äänen vaihtamista ei tueta muunnetuissa äänestyksissä.',

));
