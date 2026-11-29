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

// Banning
$lang = array_merge($lang, array(
	'1_HOUR'		=> '1 tunti',
	'30_MINS'		=> '30 minuuttia',
	'6_HOURS'		=> '6 tuntia',

	'ACP_BAN_EXPLAIN'	=> 'Täällä voit hallita käyttäjien porttikieltoja käyttäjätunnuksen, IP-osoitteen tai sähköpostiosoitteen perusteella. Nämä keinot estävät käyttäjää pääsemästä mihinkään keskustelufoorumin osaan. Voit halutessasi antaa lyhyen (enintään 3000 merkkiä) syyn porttikiellolle. Tämä näytetään ylläpitäjien lokissa. Myös porttikiellon kesto voidaan määrittää. Jos haluat porttikiellon päättyvän tiettynä päivänä etkä tietyn ajan kuluttua, valitse porttikiellon pituudeksi <span style="text-decoration: underline;">Kunnes -&gt;</span> ja anna päivämäärä <kbd>VVVV-KK-PP</kbd>-muodossa.',

	'BAN_EXCLUDE'			=> 'Vapauta porttikiellosta',
	'BAN_LENGTH'			=> 'Porttikiellon pituus',
	'BAN_REASON'			=> 'Porttikiellon syy',
	'BAN_GIVE_REASON'		=> 'Porttikiellossa olevalle näytettävä syy',
	'BAN_UPDATE_SUCCESSFUL'	=> 'Porttikieltolista on päivitetty.',
	'BANNED_UNTIL_DATE'		=> '%s asti', // Example: "until Mon 13.Jul.2009, 14:44"
	'BANNED_UNTIL_DURATION'	=> '%1$s (%2$s asti)', // Example: "7 days (until Tue 14.Jul.2009, 14:44)"

	'EMAIL_BAN'					=> 'Anna porttikielto yhdelle tai useammalle sähköpostiosoitteelle',
	'EMAIL_BAN_EXCLUDE_EXPLAIN'	=> 'Ota tämä käyttöön, jos haluat vapauttaa annetun sähköpostiosoitteen kaikista voimassa olevista porttikielloista.',
	'EMAIL_BAN_EXPLAIN'			=> 'Voit lisätä useamman kuin yhden sähköpostiosoitteen lisäämällä jokaisen omalle rivilleen. Voit käyttää *-merkkiä määritelläksesi osittaiset vastaavuudet, esimerkiksi <samp>*@hotmail.com</samp> tai <samp>*@*.domain.tld</samp>.',
	'EMAIL_NO_BANNED'			=> 'Ei porttikiellossa olevia sähköpostiosoitteita',
	'EMAIL_UNBAN'				=> 'Poista porttikielto tai vapautus sähköpostiosoitteilta',
	'EMAIL_UNBAN_EXPLAIN'		=> 'Voit poistaa porttikiellon (tai vapautuksen) usealta sähköpostiosoitteelta kerralla käyttämällä tietokoneellesi ja selaimellesi sopivaa hiiren ja näppäimistön yhdistelmää. Porttikiellosta vapautetut sähköpostiosoitteet on korostettu.',

	'IP_BAN'					=> 'Anna porttikielto yhdelle tai useammalle IP-osoitteelle',
	'IP_BAN_EXCLUDE_EXPLAIN'	=> 'Ota tämä käyttöön, jos haluat vapauttaa annetun IP-osoitteen kaikista voimassa olevista porttikielloista.',
	'IP_BAN_EXPLAIN'			=> 'Jos haluat määrittää useita IP-osoitteita tai isäntänimiä, kirjoita jokainen omalle rivilleen. IP-osoitealueen voit määrittää erottamalla alun ja lopun yhdysmerkillä (-), ja jokerimerkkinä voit käyttää merkkiä ”*”.',
	'IP_HOSTNAME'				=> 'IP-osoitteet tai isäntänimet',
	'IP_NO_BANNED'				=> 'Ei porttikiellossa olevia IP-osoitteita',
	'IP_UNBAN'					=> 'Poista porttikielto tai vapautus IP-osoitteilta',
	'IP_UNBAN_EXPLAIN'			=> 'Voit poistaa porttikiellon (tai vapautuksen) usealta IP-osoitteelta kerralla käyttämällä tietokoneellesi ja selaimellesi sopivaa hiiren ja näppäimistön yhdistelmää. Porttikiellosta vapautetut IP-osoitteet on korostettu.',

	'LENGTH_BAN_INVALID'		=> 'Päivämäärän tulee olla <kbd>VVVV-KK-PP</kbd>-muodossa.',

	'OPTIONS_BANNED'			=> 'Porttikiellossa',
	'OPTIONS_EXCLUDED'			=> 'Vapautettu',

	'PERMANENT'		=> 'Pysyvä',

	'UNTIL'						=> 'Kunnes',
	'USER_BAN'					=> 'Anna porttikielto yhdelle tai useammalle käyttäjätunnukselle',
	'USER_BAN_EXCLUDE_EXPLAIN'	=> 'Ota tämä käyttöön, jos haluat vapauttaa annetut käyttäjät kaikista voimassa olevista porttikielloista.',
	'USER_BAN_EXPLAIN'			=> 'Voit asettaa usean käyttäjätunnuksen porttikieltoon kerralla kirjoittamalla jokaisen käyttäjätunnuksen omalle rivilleen. Käytä <span style="text-decoration: underline;">Etsi jäsen</span> -toimintoa etsiäksesi käyttäjiä ja lisätäksesi heidät automaattisesti listaan.',
	'USER_NO_BANNED'			=> 'Ei porttikiellossa olevia käyttäjätunnuksia',
	'USER_UNBAN'				=> 'Poista porttikielto tai vapautus käyttäjätunnuksilta',
	'USER_UNBAN_EXPLAIN'		=> 'Voit poistaa porttikiellon (tai vapautuksen) usealta käyttäjältä kerralla käyttämällä tietokoneellesi ja selaimellesi sopivaa hiiren ja näppäimistön yhdistelmää. Porttikiellosta vapautetut käyttäjät on korostettu.',
));
