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

// Email settings
$lang = array_merge($lang, array(
	'ACP_MASS_EMAIL_EXPLAIN'		=> 'Täältä voit lähettää sähköpostiviestin joko kaikille käyttäjille tai kaikille tietyn ryhmän käyttäjille, <strong>joilla on joukkosähköpostien vastaanotto otettu käyttöön</strong>. Viesti lähetetään annettuun ylläpidon sähköpostiosoitteeseen, ja kaikki vastaanottajat saavat siitä piilokopion (BCC). Oletuksena yhteen sähköpostiin sisällytetään vain 20 vastaanottajaa, ja jos vastaanottajia on enemmän, lähetetään useampi sähköposti. Jos lähetät viestin suurelle joukolle, odota rauhassa lähetyksen jälkeen äläkä keskeytä sivun latautumista kesken. Joukkosähköpostin lähettäminen kestää normaalisti pitkään, ja saat ilmoituksen, kun toiminto on valmis.',
	'ALL_USERS'						=> 'Kaikki käyttäjät',

	'COMPOSE'				=> 'Luo uusi',

	'EMAIL_SEND_ERROR'		=> 'Sähköpostin lähetyksessä tapahtui yksi tai useampi virhe. Ole hyvä ja tarkista %sVirhelokista%s tarkemmat virheilmoitukset.',
	'EMAIL_SENT'			=> 'Viestisi on lähetetty.',
	'EMAIL_SENT_QUEUE'		=> 'Viestisi odottaa lähetystä.',

	'LOG_SESSION'			=> 'Kirjaa sähköpostin tapahtumat kriittiseen lokiin',

	'SEND_IMMEDIATELY'		=> 'Lähetä heti',
	'SEND_TO_GROUP'			=> 'Lähetä ryhmälle',
	'SEND_TO_USERS'			=> 'Lähetä käyttäjille',
	'SEND_TO_USERS_EXPLAIN'	=> 'Tähän laitetut nimet ohittavat mahdolliset ryhmien valinnat. Laita jokainen käyttäjätunnus omalle riville.',

	'MAIL_BANNED'			=> 'Lähetä viesti porttikiellossa oleville käyttäjille',
	'MAIL_BANNED_EXPLAIN'	=> 'Kun lähetät joukkosähköpostin ryhmälle, voit valita tässä, saavatko myös porttikiellossa olevat käyttäjät sähköpostin.',
	'MAIL_HIGH_PRIORITY'	=> 'Korkea',
	'MAIL_LOW_PRIORITY'		=> 'Pieni',
	'MAIL_NORMAL_PRIORITY'	=> 'Normaali',
	'MAIL_PRIORITY'			=> 'Sähköpostin tärkeys',
	'MASS_MESSAGE'			=> 'Viestisi',
	'MASS_MESSAGE_EXPLAIN'	=> 'Huomaa, että voit lähettää vain tekstiä. Kaikki muotoilut poistetaan ennen lähetystä.',

	'NO_EMAIL_MESSAGE'		=> 'Kirjoita viesti.',
	'NO_EMAIL_SUBJECT'		=> 'Anna viestille otsikko.',
));
