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
	'ACP_GROUPS_MANAGE_EXPLAIN'		=> 'Tästä paneelista voit hallita kaikkia ryhmiä. Voit poistaa, luoda ja muokata olemassa olevia ryhmiä. Lisäksi voit valita ryhmän johtajia, vaihtaa ryhmän tilaksi avoin, piilotettu tai suljettu sekä asettaa ryhmän nimen ja kuvauksen.',
	'ADD_GROUP_CATEGORY'			=> 'Lisää kategoria',
	'ADD_USERS'						=> 'Lisää käyttäjiä',
	'ADD_USERS_EXPLAIN'				=> 'Täällä voit lisätä uusia käyttäjiä ryhmään. Voit valita, tuleeko tämä ryhmä valittujen käyttäjien uudeksi oletusryhmäksi. Lisäksi voit määrittää heidät ryhmän johtajiksi. Kirjoita jokainen käyttäjätunnus omalle rivilleen.',

	'COPY_PERMISSIONS'				=> 'Kopioi oikeudet ryhmältä',
	'COPY_PERMISSIONS_EXPLAIN'		=> 'Kun ryhmä on luotu, sillä on samat oikeudet kuin täällä valitsemallasi ryhmällä.',
	'CREATE_GROUP'					=> 'Luo uusi ryhmä',

	'GROUPS_NO_MEMBERS'				=> 'Tässä ryhmässä ei ole jäseniä',
	'GROUPS_NO_MODS'				=> 'Ryhmän johtajia ei ole määritelty',

	'GROUP_APPROVE'					=> 'Hyväksy',
	'GROUP_APPROVED'				=> 'Hyväksytyt jäsenet',
	'GROUP_AVATAR'					=> 'Ryhmän avatar',
	'GROUP_AVATAR_EXPLAIN'			=> 'Tämä kuva näytetään ryhmän hallintapaneelissa.',
	'GROUP_CATEGORY_NAME'			=> 'Kategorian nimi',
	'GROUP_CLOSED'					=> 'Suljettu',
	'GROUP_COLOR'					=> 'Ryhmän väri',
	'GROUP_COLOR_EXPLAIN'			=> 'Määrittää värin, jolla jäsenten käyttäjätunnukset näytetään. Jätä tyhjäksi, jos haluat käyttää käyttäjän oletusväriä.',
	'GROUP_CONFIRM_ADD_USERS'		=> array(
		1	=> 'Haluatko varmasti lisätä käyttäjän %2$s ryhmään?',
		2	=> 'Haluatko varmasti lisätä käyttäjät %2$s ryhmään?',
	),
	'GROUP_CREATED'					=> 'Ryhmä on luotu.',
	'GROUP_DEFAULT'					=> 'Oletus',
	'GROUP_DEFS_UPDATED'			=> 'Oletusryhmä on asetettu kaikille valituille jäsenille.',
	'GROUP_DELETE'					=> 'Poista',
	'GROUP_DELETED'					=> 'Ryhmä on poistettu ja käyttäjien oletusryhmät on asetettu.',
	'GROUP_DEMOTE'					=> 'Alenna',
	'GROUP_DESC'					=> 'Ryhmän kuvaus',
	'GROUP_DETAILS'					=> 'Ryhmän tiedot',
	'GROUP_EDIT_EXPLAIN'			=> 'Täällä voit muokata jo olemassa olevaa ryhmää. Voit muokata sen nimeä, kuvausta ja tyyppiä (avoin, suljettu jne.). Voit myös asettaa joitain ryhmälle yhteisiä asetuksia, kuten väritystä ja arvonimeä. Täällä tehdyt asetukset ohittavat käyttäjän omat asetukset. Huomaa, että ryhmän jäsenet voivat muuttaa avatariaan, ellet aseta oikeuksia estääksesi tämän.',
	'GROUP_ERR_USERS_EXIST'			=> 'Antamasi käyttäjät ovat jo tämän ryhmän jäseniä.',
	'GROUP_FOUNDER_MANAGE'			=> 'Vain perustaja voi muokata',
	'GROUP_FOUNDER_MANAGE_EXPLAIN'	=> 'Rajoittaa tämän ryhmän hallinnan vain perustajille. Käyttäjät, joilla on ryhmiä koskevat oikeudet, näkevät silti tämän ryhmän sekä sen jäsenet.',
	'GROUP_HIDDEN'					=> 'Piilotettu',
	'GROUP_LANG'					=> 'Ryhmän kieli',
	'GROUP_LEAD'					=> 'Ryhmän johtajat',
	'GROUP_LEADERS_ADDED'			=> 'Ryhmälle on lisätty uudet johtajat.',
	'GROUP_LEGEND'					=> 'Näytä ryhmä selitteessä',
	'GROUP_LIST'					=> 'Nykyiset jäsenet',
	'GROUP_LIST_EXPLAIN'			=> 'Tässä on täydellinen lista tähän ryhmään kuuluvista käyttäjistä. Voit poistaa jäseniä (paitsi joistain tietyistä ryhmistä) tai tarvittaessa lisätä uusia.',
	'GROUP_MEMBERS'					=> 'Ryhmän jäsenet',
	'GROUP_MEMBERS_EXPLAIN'			=> 'Tässä on täydellinen lista tämän ryhmän jäsenistä. Se sisältää erilliset osiot johtajille, odottaville jäsenille ja nykyisille jäsenille. Täällä voit hallita kaikkea sitä, ketkä ovat tämän ryhmän jäseniä ja mikä heidän roolinsa on. Jos haluat poistaa johtajan, mutta pitää hänet silti ryhmässä, valitse Alenna äläkä Poista. Vastaavasti voit valita Ylennä, jos haluat tehdä nykyisestä jäsenestä johtajan.',
	'GROUP_MESSAGE_LIMIT'			=> 'Ryhmän yksityisviestien enimmäismäärä kansiota kohden',
	'GROUP_MESSAGE_LIMIT_EXPLAIN'	=> 'Tämä asetus ohittaa käyttäjäkohtaisen kansioiden viestirajan. Käyttäjän kaikkien ryhmien suurinta arvoa käytetään todellisena arvona.<br />Jos arvoksi asetetaan 0, tämän ryhmän kaikkien käyttäjien asetus korvataan keskustelufoorumin yleisellä asetuksella.',
	'GROUP_MODS_ADDED'				=> 'Uudet ryhmän johtajat on lisätty.',
	'GROUP_MODS_DEMOTED'			=> 'Ryhmän johtajat on alennettu.',
	'GROUP_MODS_PROMOTED'			=> 'Ryhmän jäsenet on ylennetty.',
	'GROUP_NAME'					=> 'Ryhmän nimi',
	'GROUP_NAME_TAKEN'				=> 'Antamasi ryhmän nimi on jo käytössä. Ole hyvä ja valitse toinen nimi.',
	'GROUP_OPEN'					=> 'Avoin',
	'GROUP_PENDING'					=> 'Odottavat jäsenet',
	'GROUP_MAX_RECIPIENTS'			=> 'Yksityisviestien vastaanottajien enimmäismäärä',
	'GROUP_MAX_RECIPIENTS_EXPLAIN'	=> 'Yksityisviestin vastaanottajien enimmäismäärä. Käyttäjän kaikkien ryhmien suurinta arvoa käytetään todellisena arvona.<br />Jos arvoksi asetetaan 0, tämän ryhmän kaikkien käyttäjien asetus korvataan keskustelufoorumin yleisellä asetuksella.',
	'GROUP_OPTIONS_SAVE'			=> 'Ryhmänlaajuiset vaihtoehdot',
	'GROUP_PROMOTE'					=> 'Ylennä',
	'GROUP_RANK'					=> 'Ryhmän arvonimi',
	'GROUP_RECEIVE_PM'				=> 'Ryhmälle voi lähettää yksityisviestejä',
	'GROUP_RECEIVE_PM_EXPLAIN'		=> 'Huomaa, että piilotetuille ryhmille ei voi lähettää viestejä, vaikka tämä asetus sen sallisikin.',
	'GROUP_REQUEST'					=> 'Pyynnöstä',
	'GROUP_SETTINGS_SAVE'			=> 'Ryhmänlaajuiset asetukset',
	'GROUP_SKIP_AUTH'				=> 'Vapauta ryhmän johtaja oikeuksista',
	'GROUP_SKIP_AUTH_EXPLAIN'		=> 'Jos tämä on otettu käyttöön, ryhmän johtaja ei enää peri oikeuksia ryhmältä.',
	'GROUP_SPECIAL'					=> 'Esimääritetty',
	'GROUP_TEAMPAGE'				=> 'Näytä ryhmä tiimisivulla',
	'GROUP_TYPE'					=> 'Ryhmän tyyppi',
	'GROUP_TYPE_EXPLAIN'			=> 'Tämä määrittää, ketkä käyttäjät voivat nähdä tämän ryhmän ja liittyä siihen.',
	'GROUP_UPDATED'					=> 'Ryhmän asetukset on päivitetty.',

	'GROUP_USERS_ADDED'				=> 'Uudet käyttäjät on lisätty ryhmään.',
	'GROUP_USERS_EXIST'				=> 'Valitut käyttäjät ovat jo jäseniä.',
	'GROUP_USERS_REMOVE'			=> 'Käyttäjät on poistettu ryhmästä ja uudet oletukset on asetettu.',
	'GROUP_USERS_INVALID'			=> 'Yhtään käyttäjää ei lisätty ryhmään, koska seuraavia käyttäjätunnuksia ei ole olemassa: %s',

	'LEGEND_EXPLAIN'				=> 'Nämä ryhmät näkyvät ryhmien selitteessä:',
	'LEGEND_SETTINGS'				=> 'Selitteen asetukset',
	'LEGEND_SORT_GROUPNAME'			=> 'Lajittele selite ryhmän nimen mukaan',
	'LEGEND_SORT_GROUPNAME_EXPLAIN'	=> 'Alla oleva järjestys ohitetaan, kun tämä asetus on otettu käyttöön.',

	'MANAGE_LEGEND'			=> 'Hallinnoi ryhmien selitettä',
	'MANAGE_TEAMPAGE'		=> 'Hallinnoi tiimisivua',
	'MAKE_DEFAULT_FOR_ALL'	=> 'Tee tästä ryhmästä kaikkien jäsentensä oletusryhmä',
	'MEMBERS'				=> 'Jäsenet',

	'NO_GROUP'					=> 'Ryhmää ei ole määritelty.',
	'NO_GROUPS_ADDED'			=> 'Ryhmiä ei ole vielä lisätty.',
	'NO_GROUPS_CREATED'			=> 'Ryhmiä ei ole vielä luotu.',
	'NO_PERMISSIONS'			=> 'Älä kopioi oikeuksia',
	'NO_USERS'					=> 'Et antanut yhtään käyttäjää.',
	'NO_USERS_ADDED'			=> 'Yhtään käyttäjää ei lisätty ryhmään.',
	'NO_VALID_USERS'			=> 'Et ole antanut yhtään soveliasta käyttäjää tälle toiminnolle.',

	'PENDING_MEMBERS'			=> 'Odottaa',

	'SELECT_GROUP'				=> 'Valitse ryhmä',
	'SPECIAL_GROUPS'			=> 'Esimääritetyt ryhmät',
	'SPECIAL_GROUPS_EXPLAIN'	=> 'Esimääritetyt ryhmät ovat erityisiä ryhmiä, joita ei voi poistaa eikä muokata suoraan. Voit kuitenkin lisätä käyttäjiä ja muuttaa perusasetuksia.',

	'TEAMPAGE'					=> 'Tiimisivu',
	'TEAMPAGE_DISP_ALL'			=> 'Kaikki jäsenyydet',
	'TEAMPAGE_DISP_DEFAULT'		=> 'Vain käyttäjän oletusryhmä',
	'TEAMPAGE_DISP_FIRST'		=> 'Vain ensimmäinen jäsenyys',
	'TEAMPAGE_EXPLAIN'			=> 'Nämä ryhmät näytetään tiimisivulla:',
	'TEAMPAGE_FORUMS'			=> 'Näytä valvotut keskustelualueet',
	'TEAMPAGE_FORUMS_EXPLAIN'	=> 'Mikäli tämä on otettu käyttöön, valvojien riville näytetään lista kaikista keskustelualueista, joilla heillä on valvojan oikeudet. Isoilla keskustelufoorumeilla tämä voi kuormittaa tietokantaa paljon.',
	'TEAMPAGE_MEMBERSHIPS'		=> 'Näytä käyttäjän jäsenyydet',
	'TEAMPAGE_SETTINGS'			=> 'Tiimisivun asetukset',
	'TOTAL_MEMBERS'				=> 'Jäsenet',

	'USERS_APPROVED'				=> 'Käyttäjät on hyväksytty.',
	'USER_DEFAULT'					=> 'Käyttäjän oletus',
	'USER_DEF_GROUPS'				=> 'Käyttäjien määrittelemät ryhmät',
	'USER_DEF_GROUPS_EXPLAIN'		=> 'Nämä ovat ryhmiä, jotka sinä tai joku toinen ylläpitäjä on luonut tälle keskustelufoorumille. Voit hallita jäsenyyksiä, muokata ryhmän ominaisuuksia tai jopa poistaa ryhmän.',
	'USER_GROUP_DEFAULT'			=> 'Aseta oletusryhmäksi',
	'USER_GROUP_DEFAULT_EXPLAIN'	=> 'Jos vastaat kyllä, tämä ryhmä asetetaan lisättyjen käyttäjien oletusryhmäksi.',
	'USER_GROUP_LEADER'				=> 'Aseta ryhmän johtajaksi',
));
