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
	'ABOUT_USER'			=> 'Profiili',
	'ACTIVE_IN_FORUM'		=> 'Aktiivisin alueella',
	'ACTIVE_IN_TOPIC'		=> 'Aktiivisin viestiketjussa',
	'ADD_FOE'				=> 'Lisää vihamieheksi',
	'ADD_FRIEND'			=> 'Lisää kaveriksi',
	'AFTER'					=> 'Jälkeen',

	'ALL'					=> 'Kaikki',

	'BEFORE'				=> 'Ennen',

	'CC_SENDER'				=> 'Lähetä kopio tästä sähköpostista itselleni.',
	'CONTACT_ADMIN'			=> 'Ota yhteyttä keskustelufoorumin ylläpitäjään',

	'DEST_LANG'				=> 'Kieli',
	'DEST_LANG_EXPLAIN'		=> 'Valitse vastaanottajalle sopiva kieli (jos saatavilla).',

	'EDIT_PROFILE'			=> 'Muokkaa profiilia',

	'EMAIL_BODY_EXPLAIN'	=> 'Tämä viesti lähetetään pelkkänä tekstinä. Älä käytä HTML:ää tai BBCodea. Vastausosoitteeksi asetetaan sähköpostiosoitteesi.',
	'EMAIL_DISABLED'		=> 'Pahoittelut, mutta kaikki sähköpostiin liittyvät toiminnot ovat poissa käytöstä.',
	'EMAIL_SENT'			=> 'Sähköposti on lähetetty.',
	'EMAIL_TOPIC_EXPLAIN'	=> 'Tämä viesti lähetetään pelkkänä tekstinä. Älä käytä HTML:ää tai BBCodea. Huomaa, että viestiketjun tiedot on jo lisätty viestiin. Vastausosoitteeksi asetetaan sähköpostiosoitteesi.',
	'EMPTY_ADDRESS_EMAIL'	=> 'Anna vastaanottajan kelvollinen sähköpostiosoite.',
	'EMPTY_MESSAGE_EMAIL'	=> 'Kirjoita lähetettävä sähköpostiviesti.',
	'EMPTY_MESSAGE_IM'		=> 'Kirjoita viesti.',
	'EMPTY_NAME_EMAIL'		=> 'Anna vastaanottajan oikea nimi.',
	'EMPTY_SENDER_EMAIL'	=> 'Anna kelvollinen sähköpostiosoite.',
	'EMPTY_SENDER_NAME'		=> 'Anna lähettäjän nimi.',
	'EMPTY_SUBJECT_EMAIL'	=> 'Anna sähköpostille otsikko.',
	'EQUAL_TO'				=> 'Yhtä suuri kuin',

	'FIND_USERNAME_EXPLAIN'	=> 'Tällä lomakkeella voit etsiä tiettyjä jäseniä. Kaikkia kenttiä ei tarvitse täyttää. Osittaisia osumia voit etsiä käyttämällä tähteä (*) jokerimerkkinä. Anna päivämäärät muodossa <kbd>VVVV-KK-PP</kbd>, esim. <samp>2004-02-29</samp>. Valitse yksi tai useampi käyttäjätunnus valintaruuduilla (lomakkeesta riippuen voit mahdollisesti valita useita käyttäjätunnuksia) ja palaa edelliseen lomakkeeseen napsauttamalla Valitse merkityt -painiketta.',
	'FLOOD_EMAIL_LIMIT'		=> 'Et voi lähettää uutta sähköpostia näin pian edellisen jälkeen. Yritä hetken päästä uudelleen.',

	'GROUP_LEADER'			=> 'Ryhmän johtaja',

	'HIDE_MEMBER_SEARCH'	=> 'Piilota jäsenhaku',

	'IM_ADD_CONTACT'		=> 'Lisää yhteystieto',
	'IM_DOWNLOAD_APP'		=> 'Lataa sovellus',
	'IM_JABBER'				=> 'Huomaa, että käyttäjät voivat estää kutsumattomat yhteydenotot pikaviestimillä.',
	'IM_JABBER_SUBJECT'		=> 'Tämä on automaattinen viesti. Älä vastaa! Viesti käyttäjältä %1$s sivustolta %2$s.',
	'IM_MESSAGE'			=> 'Viestisi',
	'IM_NAME'				=> 'Nimesi',
	'IM_NO_DATA'			=> 'Tälle käyttäjälle ei ole sopivia yhteystietoja.',
	'IM_NO_JABBER'			=> 'Pahoittelut, mutta suora viestintä Jabber-käyttäjien kanssa ei ole tuettu tällä keskustelufoorumilla. Sinulla täytyy olla Jabber-ohjelma asennettuna ottaaksesi yhteyttä yläpuolella olevaan henkilöön.',
	'IM_RECIPIENT'			=> 'Vastaanottaja',
	'IM_SEND'				=> 'Lähetä viesti',
	'IM_SEND_MESSAGE'		=> 'Lähetä viesti',
	'IM_SENT_JABBER'		=> 'Viestisi käyttäjälle %1$s on lähetetty.',
	'IM_USER'				=> 'Lähetä pikaviesti',

	'LAST_ACTIVE'				=> 'Viimeksi nähty',
	'LESS_THAN'					=> 'Vähemmän kuin',
	'LIST_USERS'				=> array(
		1	=> '%d käyttäjä',
		2	=> '%d käyttäjää',
	),
	'LOGIN_EXPLAIN_TEAM'		=> 'Keskustelufoorumi edellyttää, että olet rekisteröitynyt ja kirjautunut sisään nähdäksesi tiimisivun.',
	'LOGIN_EXPLAIN_MEMBERLIST'	=> 'Keskustelufoorumi edellyttää, että olet rekisteröitynyt ja kirjautunut sisään käyttääksesi jäsenluetteloa.',
	'LOGIN_EXPLAIN_SEARCHUSER'	=> 'Keskustelufoorumi edellyttää, että olet rekisteröitynyt ja kirjautunut sisään etsiäksesi käyttäjiä.',
	'LOGIN_EXPLAIN_VIEWPROFILE'	=> 'Keskustelufoorumi edellyttää, että olet rekisteröitynyt ja kirjautunut sisään nähdäksesi profiileja.',

	'MANAGE_GROUP'			=> 'Hallitse ryhmää',
	'MORE_THAN'				=> 'Enemmän kuin',

	'NO_CONTACT_FORM'		=> 'Keskustelufoorumin ylläpitäjän yhteyslomake on poistettu käytöstä.',
	'NO_CONTACT_PAGE'		=> 'Keskustelufoorumin ylläpitäjän yhteyssivu on poistettu käytöstä.',
	'NO_EMAIL'				=> 'Et voi lähettää sähköpostia tälle käyttäjälle.',
	'NO_VIEW_USERS'			=> 'Sinulla ei ole oikeuksia katsoa jäsenluetteloa tai profiileja.',

	'ORDER'					=> 'Järjestys',
	'OTHER'					=> 'Muu',

	'POST_IP'				=> 'Lähetetty IP-osoitteesta/verkkotunnuksesta',

	'REAL_NAME'				=> 'Vastaanottajan nimi',
	'RECIPIENT'				=> 'Vastaanottaja',
	'REMOVE_FOE'			=> 'Poista vihamies',
	'REMOVE_FRIEND'			=> 'Poista kaveri',

	'SELECT_MARKED'			=> 'Valitse merkityt',
	'SELECT_SORT_METHOD'	=> 'Valitse lajittelutapa',
	'SENDER_EMAIL_ADDRESS'	=> 'Sähköpostiosoitteesi',
	'SENDER_NAME'			=> 'Nimesi',
	'SEND_ICQ_MESSAGE'		=> 'Lähetä ICQ-viesti',
	'SEND_IM'				=> 'Pikaviestintä',
	'SEND_JABBER_MESSAGE'	=> 'Lähetä Jabber-viesti',
	'SEND_MESSAGE'			=> 'Viesti',
	'SEND_YIM_MESSAGE'		=> 'Lähetä YIM-viesti',
	'SORT_EMAIL'			=> 'Sähköposti',
	'SORT_LAST_ACTIVE'		=> 'Viimeksi nähty',
	'SORT_POST_COUNT'		=> 'Viestien lukumäärä',

	'USERNAME_BEGINS_WITH'	=> 'Käyttäjätunnuksen ensimmäinen kirjain',
	'USER_ADMIN'			=> 'Hallinnoi käyttäjää',
	'USER_BAN'				=> 'Porttikielto',
	'USER_BANNED'			=> 'Porttikiellossa',
	'USER_FORUM'			=> 'Käyttäjän tilastot',
	'USER_LAST_REMINDED'	=> array(
		0		=> 'Ei lähetettyjä muistutuksia',
		1		=> '%1$d muistutus lähetetty<br />» %2$s',
		2		=> '%1$d muistutusta lähetetty<br />» %2$s',
	),
	'USER_ONLINE'			=> 'Paikalla',
	'USER_PRESENCE'			=> 'Läsnäolo keskustelufoorumilla',
	'USERS_PER_PAGE'		=> 'Käyttäjiä sivulla',

	'VIEWING_PROFILE'		=> '%s - Profiili',
	'VIEW_FACEBOOK_PROFILE'	=> 'Näytä Facebook-profiili',
	'VIEW_SKYPE_PROFILE'	=> 'Näytä Skype-profiili',
	'VIEW_TWITTER_PROFILE'	=> 'Näytä X-profiili',
	'VIEW_YOUTUBE_PROFILE'	=> 'Näytä YouTube-profiili',
));
