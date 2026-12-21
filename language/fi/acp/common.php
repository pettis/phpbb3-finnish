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

// Common
$lang = array_merge($lang, array(
	'ACP_ADMINISTRATORS'		=> 'Ylläpitäjät',
	'ACP_ADMIN_LOGS'			=> 'Ylläpitäjien loki',
	'ACP_ADMIN_ROLES'			=> 'Ylläpitäjien roolit',
	'ACP_ATTACHMENTS'			=> 'Liitetiedostot',
	'ACP_ATTACHMENT_SETTINGS'	=> 'Liitetiedostojen asetukset',
	'ACP_AUTH_SETTINGS'			=> 'Tunnistautuminen',
	'ACP_AUTOMATION'			=> 'Automaatio',
	'ACP_AVATAR_SETTINGS'		=> 'Avatar-asetukset',

	'ACP_BACKUP'				=> 'Varmuuskopio',
	'ACP_BAN'					=> 'Porttikiellot',
	'ACP_BAN_EMAILS'			=> 'Porttikielto sähköpostin mukaan',
	'ACP_BAN_IPS'				=> 'Porttikielto IP:n mukaan',
	'ACP_BAN_USERNAMES'			=> 'Porttikielto käyttäjätunnusten mukaan',
	'ACP_BBCODES'				=> 'BBCode',
	'ACP_BOARD_CONFIGURATION'	=> 'Keskustelufoorumin määritykset',
	'ACP_BOARD_FEATURES'		=> 'Keskustelufoorumin ominaisuudet',
	'ACP_BOARD_MANAGEMENT'		=> 'Keskustelufoorumin hallinta',
	'ACP_BOARD_SETTINGS'		=> 'Keskustelufoorumin asetukset',
	'ACP_BOTS'					=> 'Botit',

	'ACP_CAPTCHA'				=> 'CAPTCHA',

	'ACP_CAT_CUSTOMISE'			=> 'Mukauta',
	'ACP_CAT_DATABASE'			=> 'Tietokanta',
	'ACP_CAT_DOT_MODS'			=> 'Laajennukset',
	'ACP_CAT_FORUMS'			=> 'Alueet',
	'ACP_CAT_GENERAL'			=> 'Yleinen',
	'ACP_CAT_MAINTENANCE'		=> 'Huolto',
	'ACP_CAT_PERMISSIONS'		=> 'Oikeudet',
	'ACP_CAT_POSTING'			=> 'Viestien lähetys',
	'ACP_CAT_STYLES'			=> 'Tyylit',
	'ACP_CAT_SYSTEM'			=> 'Järjestelmä',
	'ACP_CAT_USERGROUP'			=> 'Käyttäjät ja ryhmät',
	'ACP_CAT_USERS'				=> 'Käyttäjät',
	'ACP_CLIENT_COMMUNICATION'	=> 'Asiakasohjelmien viestintä',
	'ACP_COOKIE_SETTINGS'		=> 'Evästeiden asetukset',
	'ACP_CONTACT'				=> 'Yhteydenottosivu',
	'ACP_CONTACT_SETTINGS'		=> 'Yhteydenottosivun asetukset',
	'ACP_CRITICAL_LOGS'			=> 'Virheiden loki',
	'ACP_CUSTOM_PROFILE_FIELDS'	=> 'Mukautetut profiilikentät',

	'ACP_DATABASE'				=> 'Tietokannan hallinta',
	'ACP_DISALLOW'				=> 'Kiellä',
	'ACP_DISALLOW_USERNAMES'	=> 'Kiellä käyttäjätunnukset',

	'ACP_EMAIL_SETTINGS'		=> 'Sähköpostiasetukset',
	'ACP_EXTENSION_GROUPS'		=> 'Hallitse liitetiedostojen tunnisteryhmiä',
	'ACP_EXTENSION_MANAGEMENT'	=> 'Laajennusten hallinta',
	'ACP_EXTENSIONS'			=> 'Hallitse laajennuksia',

	'ACP_FORUM_BASED_PERMISSIONS'	=> 'Alueeseen perustuvat oikeudet',
	'ACP_FORUM_LOGS'				=> 'Keskustelufoorumin lokit',
	'ACP_FORUM_MANAGEMENT'			=> 'Alueiden hallinta',
	'ACP_FORUM_MODERATORS'			=> 'Alueen valvojat',
	'ACP_FORUM_PERMISSIONS'			=> 'Alueen oikeudet',
	'ACP_FORUM_PERMISSIONS_COPY'	=> 'Kopioi alueen oikeudet',
	'ACP_FORUM_ROLES'				=> 'Alueen roolit',

	'ACP_GENERAL_CONFIGURATION'		=> 'Yleisasetukset',
	'ACP_GENERAL_TASKS'				=> 'Yleiset tehtävät',
	'ACP_GLOBAL_MODERATORS'			=> 'Yleisvalvojat',
	'ACP_GLOBAL_PERMISSIONS'		=> 'Yleiset oikeudet',
	'ACP_GROUPS'					=> 'Ryhmät',
	'ACP_GROUPS_FORUM_PERMISSIONS'	=> 'Ryhmien oikeudet alueittain',
	'ACP_GROUPS_MANAGE'				=> 'Hallitse ryhmiä',
	'ACP_GROUPS_MANAGEMENT'			=> 'Ryhmien hallinta',
	'ACP_GROUPS_PERMISSIONS'		=> 'Ryhmien oikeudet',
	'ACP_GROUPS_POSITION'			=> 'Hallitse ryhmien sijainteja',

	'ACP_HELP_PHPBB'			=> 'Auta tukemaan phpBB:tä',

	'ACP_ICONS'					=> 'Viestiketjujen kuvakkeet',
	'ACP_ICONS_SMILIES'			=> 'Viestiketjujen kuvakkeet/hymiöt',
	'ACP_INACTIVE_USERS'		=> 'Aktivoimattomat käyttäjät',
	'ACP_INDEX'					=> 'Ylläpidon hallintapaneelin etusivu',

	'ACP_JABBER_SETTINGS'		=> 'Jabber-asetukset',

	'ACP_LANGUAGE'				=> 'Kielten hallinta',
	'ACP_LANGUAGE_PACKS'		=> 'Kielipaketit',
	'ACP_LOAD_SETTINGS'			=> 'Kuormituksen asetukset',
	'ACP_LOGGING'				=> 'Lokit',

	'ACP_MAIN'					=> 'Ylläpidon hallintapaneelin etusivu',

	'ACP_MANAGE_ATTACHMENTS'			=> 'Hallitse liitetiedostoja',
	'ACP_MANAGE_ATTACHMENTS_EXPLAIN'	=> 'Tässä voit katsoa ja poistaa viestien ja yksityisviestien liitetiedostot.',

	'ACP_MANAGE_EXTENSIONS'		=> 'Hallitse liitetiedostojen tunnisteita',
	'ACP_MANAGE_FORUMS'			=> 'Hallitse alueita',
	'ACP_MANAGE_RANKS'			=> 'Hallitse arvonimiä',
	'ACP_MANAGE_REASONS'		=> 'Hallitse raportin ja hylkäyksen syitä',
	'ACP_MANAGE_USERS'			=> 'Hallitse käyttäjiä',
	'ACP_MASS_EMAIL'			=> 'Joukkosähköposti',
	'ACP_MESSAGES'				=> 'Viestit',
	'ACP_MESSAGE_SETTINGS'		=> 'Yksityisviestien asetukset',
	'ACP_MODULE_MANAGEMENT'		=> 'Moduulien hallinta',
	'ACP_MOD_LOGS'				=> 'Valvojien loki',
	'ACP_MOD_ROLES'				=> 'Valvojien roolit',

	'ACP_NO_ITEMS'				=> 'Ei vielä kohteita.',

	'ACP_ORPHAN_ATTACHMENTS'	=> 'Orvot liitetiedostot',

	'ACP_PERMISSIONS'			=> 'Oikeudet',
	'ACP_PERMISSION_MASKS'		=> 'Oikeuksien maskit',
	'ACP_PERMISSION_ROLES'		=> 'Oikeuksien roolit',
	'ACP_PERMISSION_TRACE'		=> 'Oikeuksien jäljitys',
	'ACP_PHP_INFO'				=> 'PHP:n tiedot',
	'ACP_POST_SETTINGS'			=> 'Viestien lähetyksen asetukset',
	'ACP_PRUNE_FORUMS'			=> 'Alueiden siivous',
	'ACP_PRUNE_USERS'			=> 'Käyttäjien siivous',
	'ACP_PRUNING'				=> 'Siivous',

	'ACP_QUICK_ACCESS'			=> 'Pikalinkit',

	'ACP_RANKS'					=> 'Arvonimet',
	'ACP_REASONS'				=> 'Raportin ja hylkäyksen syyt',
	'ACP_REGISTER_SETTINGS'		=> 'Rekisteröitymisen asetukset',

	'ACP_RESTORE'				=> 'Palauta',

	'ACP_FEED'					=> 'Syötteiden hallinta',
	'ACP_FEED_SETTINGS'			=> 'Syötteiden asetukset',

	'ACP_SEARCH'				=> 'Hakutoiminnon määritykset',
	'ACP_SEARCH_INDEX'			=> 'Hakuindeksi',
	'ACP_SEARCH_SETTINGS'		=> 'Hakutoiminnon asetukset',

	'ACP_SECURITY_SETTINGS'		=> 'Tietoturva-asetukset',
	'ACP_SERVER_CONFIGURATION'	=> 'Palvelimen määritykset',
	'ACP_SERVER_SETTINGS'		=> 'Palvelimen asetukset',
	'ACP_SIGNATURE_SETTINGS'	=> 'Allekirjoituksen asetukset',
	'ACP_SMILIES'				=> 'Hymiöt',
	'ACP_STYLE_MANAGEMENT'		=> 'Tyylien hallinta',
	'ACP_STYLES'				=> 'Tyylit',
	'ACP_STYLES_CACHE'			=> 'Tyhjennä välimuisti',
	'ACP_STYLES_INSTALL'		=> 'Asenna tyylejä',

	'ACP_SUBMIT_CHANGES'		=> 'Lähetä muutokset',

	'ACP_TEMPLATES'				=> 'Mallipohjat',
	'ACP_THEMES'				=> 'Teemat',

	'ACP_UPDATE'					=> 'Päivitys',
	'ACP_USERS_FORUM_PERMISSIONS'	=> 'Käyttäjien oikeudet alueittain',
	'ACP_USERS_LOGS'				=> 'Käyttäjien lokit',
	'ACP_USERS_PERMISSIONS'			=> 'Käyttäjien oikeudet',
	'ACP_USER_ATTACH'				=> 'Liitetiedostot',
	'ACP_USER_AVATAR'				=> 'Avatar',
	'ACP_USER_FEEDBACK'				=> 'Muistiinpanot',
	'ACP_USER_GROUPS'				=> 'Ryhmät',
	'ACP_USER_MANAGEMENT'			=> 'Käyttäjien hallinta',
	'ACP_USER_OVERVIEW'				=> 'Yleiskatsaus',
	'ACP_USER_PERM'					=> 'Oikeudet',
	'ACP_USER_PREFS'				=> 'Asetukset',
	'ACP_USER_PROFILE'				=> 'Profiili',
	'ACP_USER_RANK'					=> 'Arvonimi',
	'ACP_USER_ROLES'				=> 'Käyttäjien roolit',
	'ACP_USER_SECURITY'				=> 'Käyttäjän tietoturva',
	'ACP_USER_SIG'					=> 'Allekirjoitus',
	'ACP_USER_WARNINGS'				=> 'Varoitukset',

	'ACP_VC_SETTINGS'					=> 'Roskapostibottien torjunta',
	'ACP_VC_CAPTCHA_DISPLAY'			=> 'CAPTCHA-kuvan esikatselu',
	'ACP_VERSION_CHECK'					=> 'Tarkista päivitysten saatavuus',
	'ACP_VIEW_ADMIN_PERMISSIONS'		=> 'Näytä ylläpitäjän oikeudet',
	'ACP_VIEW_FORUM_MOD_PERMISSIONS'	=> 'Näytä alueen valvojien oikeudet',
	'ACP_VIEW_FORUM_PERMISSIONS'		=> 'Näytä alueen oikeudet',
	'ACP_VIEW_GLOBAL_MOD_PERMISSIONS'	=> 'Näytä yleisvalvojien oikeudet',
	'ACP_VIEW_USER_PERMISSIONS'			=> 'Näytä käyttäjien oikeudet',

	'ACP_WORDS'					=> 'Sanasensuuri',

	'ACTION'				=> 'Toiminto',
	'ACTIONS'				=> 'Toiminnot',
	'ACTIVATE'				=> 'Aktivoi',
	'ADD'					=> 'Lisää',
	'ADMIN'					=> 'Ylläpito',
	'ADMIN_INDEX'			=> 'Ylläpidon etusivu',
	'ADMIN_PANEL'			=> 'Ylläpidon hallintapaneeli',

	'ADM_LOGOUT'			=> 'Kirjaudu&nbsp;ulos ylläpidon hallintapaneelista',
	'ADM_LOGGED_OUT'		=> 'Olet kirjautunut ulos ylläpidon hallintapaneelista',

	'BACK'					=> 'Takaisin',

	'CONTAINER_EXCEPTION' => 'phpBB kohtasi virheen rakentaessaan säiliötä asennetun laajennuksen takia. Tämän vuoksi kaikki laajennukset on väliaikaisesti poistettu käytöstä. Kokeile tyhjentää keskustelufoorumisi välimuisti. Kaikki laajennukset otetaan automaattisesti uudelleen käyttöön, kun säiliön virhe on ratkaistu. Jos virhe toistuu, hae tukea osoitteesta <a href="https://www.phpbb.com/support">phpBB.com</a>.',
	'EXCEPTION' => 'Poikkeus',

	'COLOUR_SWATCH'			=> 'Web-turvalliset värit',
	'CONFIG_UPDATED'		=> 'Asetukset on päivitetty.',
	'CRON_LOCK_ERROR'		=> 'Cron-lukitusta ei saatu.',
	'CRON_NO_SUCH_TASK'		=> 'Cron-tehtävää ”%s” ei löytynyt.',
	'CRON_NO_TASK'			=> 'Yhtään cron-tehtävää ei tarvitse suorittaa juuri nyt.',
	'CRON_NO_TASKS'			=> 'Cron-tehtäviä ei löytynyt.',
	'CSV_INVALID'			=> 'Annettu pilkuilla erotettu asetus ”%1$s” on virheellinen. Arvot on erotettava toisistaan pelkillä pilkuilla, eikä alussa tai lopussa saa olla erottimia.',
	'CURRENT_VERSION'		=> 'Nykyinen versio',

	'DEACTIVATE'				=> 'Poista aktivointi',
	'DIRECTORY_DOES_NOT_EXIST'	=> 'Polkua ”%s” ei ole olemassa.',
	'DIRECTORY_NOT_DIR'			=> 'Antamasi polku ”%s” ei ole hakemisto.',
	'DIRECTORY_NOT_WRITABLE'	=> 'Antamaasi polkuun ”%s” ei voi kirjoittaa.',
	'DISABLE'					=> 'Poista käytöstä',
	'DOWNLOAD'					=> 'Lataa tietokoneellesi',
	'DOWNLOAD_AS'				=> 'Lataa muodossa',
	'DOWNLOAD_STORE'			=> 'Lataa tai tallenna tiedosto',
	'DOWNLOAD_STORE_EXPLAIN'	=> 'Voit ladata tiedoston tai tallentaa sen <samp>store/</samp>-hakemistoon.',
	'DOWNLOADS'					=> 'Lataukset',

	'EDIT'					=> 'Muokkaa',
	'ENABLE'				=> 'Ota käyttöön',
	'EXPORT_DOWNLOAD'		=> 'Lataa',
	'EXPORT_STORE'			=> 'Tallenna',

	'GENERAL_OPTIONS'		=> 'Yleiset asetukset',
	'GENERAL_SETTINGS'		=> 'Yleiset asetukset',
	'GLOBAL_MASK'			=> 'Yleinen oikeuksien maski',

	'INSTALL'				=> 'Asenna',
	'IP'					=> 'Käyttäjän IP-osoite',
	'IP_HOSTNAME'			=> 'IP-osoitteet tai isäntänimet',

	'LATEST_VERSION'		=> 'Viimeisin versio',
	'LOAD_NOTIFICATIONS'			=> 'Näytä ilmoitukset',
	'LOAD_NOTIFICATIONS_EXPLAIN'	=> 'Näytä ilmoitusluettelo jokaisella sivulla (yleensä sivun yläosassa).',
	'LOGGED_IN_AS'			=> 'Olet kirjautunut sisään käyttäjänä:',
	'LOGIN_ADMIN'			=> 'Sinun tulee olla tunnistettu käyttäjä hallinnoidaksesi keskustelufoorumia.',
	'LOGIN_ADMIN_CONFIRM'	=> 'Kirjaudu sisään uudelleen hallinnoidaksesi keskustelufoorumia.',
	'LOGIN_ADMIN_SUCCESS'	=> 'Tunnistautuminen onnistui, ja sinut ohjataan hetken kuluttua ylläpidon hallintapaneeliin.',
	'LOOK_UP_FORUM'			=> 'Valitse keskustelualue',
	'LOOK_UP_FORUMS_EXPLAIN'=> 'Voit valita useamman kuin yhden alueen.',

	'MANAGE'				=> 'Hallitse',
	'MENU_TOGGLE'			=> 'Näytä tai piilota sivuvalikko',
	'MORE'					=> 'Lisää',			// Not used at the moment
	'MORE_INFORMATION'		=> 'Lisätietoja »',
	'MOVE_DOWN'				=> 'Siirrä alas',
	'MOVE_UP'				=> 'Siirrä ylös',

	'NOTIFY'				=> 'Ilmoitus',
	'NO_ADMIN'				=> 'Sinulla ei ole oikeutta hallinnoida tätä keskustelufoorumia.',
	'NO_EMAILS_DEFINED'		=> 'Kelvollisia sähköpostiosoitteita ei löytynyt.',
	'NO_FILES_TO_DELETE'	=> 'Poistettaviksi valitsemiasi liitetiedostoja ei ole olemassa.',
	'NO_PASSWORD_SUPPLIED'	=> 'Anna salasanasi päästäksesi ylläpidon hallintapaneeliin.',

	'OFF'					=> 'Pois käytöstä',
	'ON'					=> 'Käytössä',

	'PARSE_BBCODE'						=> 'Käsittele BBCode',
	'PARSE_SMILIES'						=> 'Käsittele hymiöt',
	'PARSE_URLS'						=> 'Käsittele linkit',
	'PERMISSIONS_TRANSFERRED'			=> 'Oikeudet on siirretty',
	'PERMISSIONS_TRANSFERRED_EXPLAIN'	=> 'Selaat keskustelufoorumia samoilla oikeuksilla kuin käyttäjä %1$s. Näet keskustelufoorumin sellaisena kuin tämä käyttäjä sen näkee. Et pääse ylläpidon hallintapaneeliin, sillä ylläpitäjän oikeuksia ei ole siirretty. Voit palauttaa <a href="%2$s"><strong>omat oikeutesi</strong></a> koska tahansa.',
	'PROCEED_TO_ACP'					=> '%sJatka ylläpidon hallintapaneeliin%s',

	'RELEASE_ANNOUNCEMENT'		=> 'Tiedote',
	'REMIND'							=> 'Muistuta',
	'REPARSE_LOCK_ERROR'				=> 'Toinen prosessi suorittaa jo uudelleenjäsennystä.',
	'RESYNC'							=> 'Synkronoi',

	'RUNNING_TASK'			=> 'Tehtävä %s käynnissä.',
	'SELECT_ANONYMOUS'		=> 'Valitse vierailija',
	'SELECT_OPTION'			=> 'Valitse vaihtoehto',

	'SETTING_TOO_LOW'		=> 'Antamasi arvo asetukselle ”%1$s” on liian pieni. Vähimmäisarvo on %2$d.',
	'SETTING_TOO_BIG'		=> 'Antamasi arvo asetukselle ”%1$s” on liian suuri. Enimmäisarvo on %2$d.',
	'SETTING_TOO_LONG'		=> 'Antamasi arvo asetukselle ”%1$s” on liian pitkä. Enimmäispituus on %2$d.',
	'SETTING_TOO_SHORT'		=> 'Antamasi arvo asetukselle ”%1$s” on liian lyhyt. Vähimmäispituus on %2$d.',

	'SHOW_ALL_OPERATIONS'	=> 'Näytä kaikki toiminnot',

	'TASKS_NOT_READY'			=> 'Tehtävät, jotka eivät ole valmiina suoritettaviksi:',
	'TASKS_READY'			=> 'Suoritettaviksi valmiit tehtävät:',
	'TOTAL_SIZE'			=> 'Koko yhteensä',

	'UCP'					=> 'Käyttäjän hallintapaneeli',
	'URL_INVALID'			=> 'Asetukselle ”%1$s” annettu URL-osoite ei kelpaa.',
	'URL_SCHEME_INVALID'	=> 'Pilkuilla erotellun asetuksen ”%1$s” URL-skeema ”%2$s” on virheellinen. Skeeman on alettava latinalaisella kirjaimella, jota seuraa kirjaimia, numeroita, yhdysmerkkejä tai pisteitä.',
	'USERNAMES_EXPLAIN'		=> 'Kirjoita jokainen käyttäjätunnus omalle rivilleen.',
	'USER_CONTROL_PANEL'	=> 'Käyttäjän hallintapaneeli',

	'UPDATE_NEEDED'			=> 'Keskustelufoorumi ei ole ajan tasalla.',
	'UPDATE_NOT_NEEDED'		=> 'Keskustelufoorumi on ajan tasalla.',
	'UPDATES_AVAILABLE'		=> 'Päivityksiä saatavilla:',

	'WARNING'				=> 'Varoitus',
));

// PHP info
$lang = array_merge($lang, array(
	'ACP_PHP_INFO_EXPLAIN'	=> 'Tällä sivulla on tietoa palvelimelle asennetusta PHP-versiosta. Tietoa löytyy ladatuista moduuleista, ympäristömuuttujista ja asetuksista. Näistä tiedoista voi olla hyötyä virhetilanteita ratkottaessa. Huomaa, että jotkut palveluntarjoajat saattavat rajoittaa tällä sivulla näkyviä tietoja tietoturvasyistä. Näitä tietoja ei pidä levittää julkisesti, paitsi jos phpBB:n <a href="https://www.phpbb.com/about/team/">tiimin virallinen jäsen</a> sitä kysyy tukifoorumilla.',

	'NO_PHPINFO_AVAILABLE'	=> 'PHP:n tietoja ei voitu hakea. Phpinfo() on poistettu käytöstä tietoturvasyistä.',
));

// Logs
$lang = array_merge($lang, array(
	'ACP_ADMIN_LOGS_EXPLAIN'	=> 'Tässä on listattuna kaikki keskustelufoorumin ylläpitäjien suorittamat toiminnot. Voit muokata järjestystä käyttäjätunnuksen, päivämäärän, IP:n tai toiminnon mukaan. Voit poistaa yksittäisiä merkintöjä tai koko lokin, jos sinulla on tarvittavat oikeudet käytössäsi.',
	'ACP_CRITICAL_LOGS_EXPLAIN'	=> 'Tässä on listattuna keskustelufoorumin suorittamat toiminnot. Tämän lokin tiedoista voi olla apua tiettyjen ongelmien, kuten sähköpostien perillemenon epäonnistumisen, selvittämisessä. Voit muokata järjestystä käyttäjätunnuksen, päivämäärän, IP:n tai toiminnon mukaan. Voit poistaa yksittäisiä merkintöjä tai koko lokin, jos sinulla on tarvittavat oikeudet käytössäsi.',
	'ACP_MOD_LOGS_EXPLAIN'		=> 'Tässä on listattuna kaikki keskustelualueilla, viestiketjuissa ja viesteissä tehdyt toiminnot sekä valvojien käyttäjille tekemät toiminnot, porttikielto mukaan lukien. Voit muokata järjestystä käyttäjätunnuksen, päivämäärän, IP:n tai toiminnon mukaan. Voit poistaa yksittäisiä merkintöjä tai koko lokin, jos sinulla on tarvittavat oikeudet käytössäsi.',
	'ACP_USERS_LOGS_EXPLAIN'	=> 'Tässä on listattuna kaikki käyttäjien tekemät tai käyttäjiin kohdistuvat toiminnot (raportit, varoitukset ja käyttäjämuistiinpanot).',
	'ALL_ENTRIES'				=> 'Kaikki merkinnät',

	'DISPLAY_LOG'	=> 'Näytä merkinnät ajalta',

	'NO_ENTRIES'	=> 'Tältä ajanjaksolta ei ole lokimerkintöjä.',

	'SORT_IP'		=> 'IP-osoite',
	'SORT_DATE'		=> 'Päivämäärä',
	'SORT_ACTION'	=> 'Lokitapahtuma',
));

// Index page
$lang = array_merge($lang, array(
	'ADMIN_INTRO'				=> 'Kiitos, että valitsit phpBB:n keskustelufoorumiksesi. Tällä sivulla näet yleiskatsauksen keskustelufoorumisi tilastoihin. Vasemmalla olevien linkkien kautta voit hallita kaikkia keskustelufoorumisi osa-alueita. Jokaisella sivulla on ohjeet siitä, kuinka työkaluja käytetään.',
	'ADMIN_LOG'					=> 'Ylläpitäjien kirjatut toiminnot',
	'ADMIN_LOG_INDEX_EXPLAIN'	=> 'Tässä on yleiskatsaus keskustelufoorumin ylläpitäjien viiteen viimeisimpään toimintoon. Koko lokin voit katsoa vastaavasta valikkokohdasta tai alla olevan linkin kautta.',
	'AVATAR_DIR_SIZE'			=> 'Avatar-hakemiston koko',

	'BOARD_STARTED'		=> 'Keskustelufoorumi käynnistyi',
	'BOARD_VERSION'		=> 'Keskustelufoorumin versio',

	'DATABASE_SERVER_INFO'	=> 'Tietokantapalvelin',
	'DATABASE_SIZE'			=> 'Tietokannan koko',

	// Environment configuration checks, mbstring related
	'ERROR_MBSTRING_FUNC_OVERLOAD'					=> 'Funktioiden ylikuormitusta (function overloading) ei ole määritetty oikein',
	'ERROR_MBSTRING_FUNC_OVERLOAD_EXPLAIN'			=> '<var>mbstring.func_overload</var>-asetuksen arvon on oltava 0 tai 4. Voit tarkistaa nykyisen arvon <samp>PHP:n tiedot</samp> -sivulta.',
	'ERROR_MBSTRING_ENCODING_TRANSLATION'			=> 'Läpinäkyvää merkistökoodausta ei ole määritetty oikein',
	'ERROR_MBSTRING_ENCODING_TRANSLATION_EXPLAIN'	=> '<var>mbstring.encoding_translation</var>-asetuksen arvon on oltava 0. Voit tarkistaa nykyisen arvon <samp>PHP:n tiedot</samp> -sivulta.',
	'ERROR_MBSTRING_HTTP_INPUT'						=> 'HTTP-syötteen merkistömuunnosta ei ole määritetty oikein',
	'ERROR_MBSTRING_HTTP_INPUT_EXPLAIN'				=> '<var>mbstring.http_input</var>-asetuksen arvo on jätettävä tyhjäksi tai asetettava arvoon <samp>UTF-8</samp>. Voit tarkistaa nykyisen arvon <samp>PHP:n tiedot</samp> -sivulta.',
	'ERROR_MBSTRING_HTTP_OUTPUT'					=> 'HTTP-tulosteen merkistömuunnosta ei ole määritetty oikein',
	'ERROR_MBSTRING_HTTP_OUTPUT_EXPLAIN'			=> '<var>mbstring.http_output</var>-asetuksen arvo on jätettävä tyhjäksi tai asetettava arvoon <samp>UTF-8</samp>. Voit tarkistaa nykyisen arvon <samp>PHP:n tiedot</samp> -sivulta.',
	'ERROR_DEFAULT_CHARSET'							=> 'Oletusmerkistö on virheellisesti määritetty',
	'ERROR_DEFAULT_CHARSET_EXPLAIN'					=> '<var>default_charset</var>-asetuksen arvon täytyy olla <samp>UTF-8</samp>. Voit tarkistaa nykyisen arvon <samp>PHP:n tiedot</samp> -sivulta.',

	'FILES_PER_DAY'		=> 'Liitetiedostoja päivässä',
	'FORUM_STATS'		=> 'Keskustelufoorumin tilastot',

	'GZIP_COMPRESSION'	=> 'Gzip-pakkaus',

	'NO_SEARCH_INDEX'	=> 'Valitulla hakukoneella ei ole hakuindeksiä.<br />Luo hakuindeksi hakukoneelle ”%1$s” osiossa %2$shakuindeksi%3$s.',
	'NOT_AVAILABLE'		=> 'Ei saatavilla',
	'NUMBER_FILES'		=> 'Liitetiedostojen lukumäärä',
	'NUMBER_POSTS'		=> 'Viestien lukumäärä',
	'NUMBER_TOPICS'		=> 'Viestiketjujen lukumäärä',
	'NUMBER_USERS'		=> 'Käyttäjien lukumäärä',
	'NUMBER_ORPHAN'		=> 'Orvot liitetiedostot',

	'PHP_VERSION'		=> 'PHP-versio',
	'PHP_VERSION_OLD'	=> 'Palvelimella olevaa PHP-versiota (%1$s) ei enää tueta tulevissa phpBB-versioissa. Vähimmäisvaatimus on jatkossa PHP %2$s. %3$sLisätietoja%4$s',

	'POSTS_PER_DAY'		=> 'Viestejä päivässä',

	'PURGE_CACHE'			=> 'Tyhjennä välimuisti',
	'PURGE_CACHE_CONFIRM'	=> 'Haluatko varmasti tyhjentää välimuistin?',
	'PURGE_CACHE_EXPLAIN'	=> 'Tyhjennä kaikki välimuistiin tallennetut tiedot, myös välimuistissa olevat mallipohjatiedostot ja kyselyt.',
	'PURGE_CACHE_SUCCESS'	=> 'Välimuistin tyhjennys onnistui.',

	'PURGE_SESSIONS'			=> 'Tyhjennä istunnot',
	'PURGE_SESSIONS_CONFIRM'	=> 'Haluatko varmasti tyhjentää istunnot? Tämä kirjaa kaikki käyttäjät ulos.',
	'PURGE_SESSIONS_EXPLAIN'	=> 'Tyhjennä kaikki istunnot. Tämä kirjaa kaikki käyttäjät ulos tyhjentämällä istuntotaulun.',
	'PURGE_SESSIONS_SUCCESS'	=> 'Istuntojen tyhjennys onnistui.',

	'RESET_DATE'					=> 'Nollaa keskustelufoorumin aloituspäivämäärä',
	'RESET_DATE_CONFIRM'			=> 'Haluatko varmasti asettaa keskustelufoorumin aloituspäivämäärän uudelleen?',
	'RESET_DATE_SUCCESS'				=> 'Keskustelufoorumin aloituspäivämäärä asetettu uudelleen',
	'RESET_ONLINE'					=> 'Nollaa suurin koskaan paikalla ollut käyttäjämäärä',
	'RESET_ONLINE_CONFIRM'			=> 'Haluatko varmasti nollata suurimman koskaan paikalla olleen käyttäjämäärän laskurin?',
	'RESET_ONLINE_SUCCESS'				=> 'Suurin koskaan paikalla ollut käyttäjämäärä nollattu',
	'RESYNC_POSTCOUNTS'				=> 'Synkronoi viestien lukumäärä',
	'RESYNC_POSTCOUNTS_EXPLAIN'		=> 'Vain olemassa olevat viestit lasketaan. Siivottuja viestejä ei huomioida.',
	'RESYNC_POSTCOUNTS_CONFIRM'		=> 'Haluatko varmasti laskea viestien lukumäärän uudelleen?',
	'RESYNC_POSTCOUNTS_SUCCESS'			=> 'Viestien lukumäärät on synkronoitu',
	'RESYNC_POST_MARKING'			=> 'Synkronoi pisteistetyt viestiketjut',
	'RESYNC_POST_MARKING_CONFIRM'	=> 'Haluatko varmasti synkronoida pisteistetyt viestiketjut?',
	'RESYNC_POST_MARKING_EXPLAIN'	=> 'Poistaa ensin merkinnän kaikista viestiketjuista ja merkitsee sen jälkeen oikein ne viestiketjut, joissa on ollut toimintaa viimeisen puolen vuoden aikana.',
	'RESYNC_POST_MARKING_SUCCESS'	=> 'Pisteistetyt viestiketjut synkronoitu',
	'RESYNC_STATS'					=> 'Synkronoi tilastot',
	'RESYNC_STATS_CONFIRM'			=> 'Haluatko varmasti synkronoida tilastot?',
	'RESYNC_STATS_EXPLAIN'			=> 'Laskee viestit, viestiketjut, käyttäjät ja tiedostot uudelleen.',
	'RESYNC_STATS_SUCCESS'			=> 'Tilastot synkronoitu',
	'RUN'							=> 'Suorita',

	'STATISTIC'					=> 'Tilastot',
	'STATISTIC_RESYNC_OPTIONS'	=> 'Synkronoi tai nollaa tilastot',

	'TIMEZONE_INVALID'	=> 'Valitsemasi aikavyöhyke ei kelpaa.',
	'TIMEZONE_SELECTED'	=> '(valittu aikavyöhyke)',
	'TOPICS_PER_DAY'	=> 'Viestiketjuja päivässä',

	'UPLOAD_DIR_SIZE'	=> 'Lähetettyjen liitetiedostojen koko',
	'USERS_PER_DAY'		=> 'Käyttäjiä päivässä',

	'VALUE'							=> 'Arvo',
	'VERSIONCHECK_FAIL'				=> 'Uusimman version tietojen haku epäonnistui.',
	'VERSIONCHECK_FORCE_UPDATE'		=> 'Tarkista versio uudelleen',
	'VERSION_CHECK'					=> 'Versiotarkistus',
	'VERSION_CHECK_EXPLAIN'			=> 'Tarkistaa, onko phpBB-asennuksesi ajan tasalla.',
	'VERSIONCHECK_INVALID_ENTRY'	=> 'Viimeisimmän version tiedot sisältävät kohteen, jota ei tueta.',
	'VERSIONCHECK_INVALID_URL'		=> 'Viimeisimmän version tiedot sisältävät virheellisen URL-osoitteen.',
	'VERSIONCHECK_INVALID_VERSION'	=> 'Viimeisimmän version tiedot sisältävät virheellisen version.',
	'VERSION_NOT_UP_TO_DATE_ACP'	=> 'phpBB-asennuksesi ei ole ajan tasalla.<br />Alla on linkki julkaisutiedotteeseen, joka sisältää lisätietoja päivityksestä ja päivitysohjeet.',
	'VERSION_NOT_UP_TO_DATE_TITLE'	=> 'phpBB-asennuksesi ei ole ajan tasalla.',
	'VERSION_UP_TO_DATE_ACP'		=> 'phpBB-asennuksesi on ajan tasalla. Päivityksiä ei ole tällä hetkellä saatavilla.',
	'VIEW_ADMIN_LOG'				=> 'Näytä ylläpitäjien loki',
	'VIEW_INACTIVE_USERS'			=> 'Näytä aktivoimattomat käyttäjät',

	'WELCOME_PHPBB'			=> 'Tervetuloa phpBB:hen',
	'WRITABLE_CONFIG'		=> 'Asetustiedostosi (config.php) on kaikkien kirjoitettavissa. Suosittelemme painokkaasti, että muutat tiedoston oikeudet muotoon 640 tai ainakin 644 (esimerkiksi: <a href="http://en.wikipedia.org/wiki/Chmod" rel="external">chmod</a> 640 config.php).',
));

// Inactive Users
$lang = array_merge($lang, array(
	'INACTIVE_DATE'					=> 'Aktivoimattomana alkaen',
	'INACTIVE_REASON'				=> 'Syy',
	'INACTIVE_REASON_MANUAL'		=> 'Ylläpitäjä poisti tilin aktivoinnin',
	'INACTIVE_REASON_PROFILE'		=> 'Profiilin tietoja muokattiin',
	'INACTIVE_REASON_REGISTER'		=> 'Vastikään rekisteröity tili',
	'INACTIVE_REASON_REMIND'		=> 'Käyttäjä on pakotettu aktivoimaan tilinsä uudelleen',
	'INACTIVE_REASON_UNKNOWN'		=> 'Tuntematon',
	'INACTIVE_USERS'				=> 'Aktivoimattomat käyttäjät',
	'INACTIVE_USERS_EXPLAIN'		=> 'Tässä on lista rekisteröityneistä käyttäjistä, joiden tilit ovat aktivoimattomia. Voit halutessasi aktivoida tai poistaa nämä käyttäjät tai muistuttaa heitä (lähettämällä sähköpostia).',
	'INACTIVE_USERS_EXPLAIN_INDEX'	=> 'Tässä listassa on kymmenen viimeksi rekisteröitynyttä käyttäjää, joiden tilit ovat aktivoimattomia. Tilit ovat aktivoimattomia joko siksi, että rekisteröitymisen asetuksissa on otettu käyttöön tilien aktivointi eikä näiden käyttäjien tilejä ole vielä aktivoitu, tai siksi, että tilien aktivointi on poistettu. Alla olevan linkin kautta pääset koko listaan, jossa voit halutessasi aktivoida tai poistaa nämä käyttäjät tai muistuttaa heitä (lähettämällä sähköpostia).',

	'NO_INACTIVE_USERS'	=> 'Ei aktivoimattomia käyttäjiä',

	'SORT_INACTIVE'		=> 'Aktivoimattomana alkaen',
	'SORT_LAST_VISIT'	=> 'Viimeksi vieraillut',
	'SORT_REASON'		=> 'Syy',
	'SORT_REG_DATE'		=> 'Rekisteröitymispäivämäärä',
	'SORT_LAST_REMINDER'=> 'Viimeksi muistutettu',
	'SORT_REMINDER'		=> 'Muistutus lähetetty',

	'USER_IS_INACTIVE'		=> 'Käyttäjä on aktivoimaton',
));

// Help support phpBB page
$lang = array_merge($lang, array(
	'EXPLAIN_SEND_STATISTICS'	=> 'Lähetä phpBB:lle tietoja palvelimestasi ja keskustelufoorumisi asetuksista tilastollista analyysia varten. Kaikki tiedot, joista sinut tai verkkosivustosi voisi tunnistaa, on poistettu – lähetettävä tieto on täysin <strong>anonyymiä</strong>. Perustamme tulevia phpBB-versioita koskevat päätökset näihin tietoihin. Tilastot ovat julkisesti saatavilla. Jaamme nämä tiedot myös PHP-projektin kanssa, jonka ohjelmointikielellä phpBB on tehty.',
	'EXPLAIN_SHOW_STATISTICS'	=> 'Alla olevalla painikkeella voit esikatsella kaikkia lähetettäviä muuttujia.',
	'DONT_SEND_STATISTICS'		=> 'Palaa ylläpidon hallintapaneeliin, jos et halua lähettää tilastotietoja phpBB:lle.',
	'GO_ACP_MAIN'				=> 'Siirry ylläpidon hallintapaneelin aloitussivulle',
	'HIDE_STATISTICS'			=> 'Piilota tiedot',
	'SEND_STATISTICS'			=> 'Lähetä tilastotiedot',
	'SEND_STATISTICS_LONG'		=> 'Lähetä tilastollisia tietoja',
	'SHOW_STATISTICS'			=> 'Näytä tiedot',
	'THANKS_SEND_STATISTICS'	=> 'Kiitämme tietojen lähetyksestä.',
	'FAIL_SEND_STATISTICS'		=> 'phpBB ei onnistunut tilastotietojen lähettämisessä',
));

// Log Entries
$lang = array_merge($lang, array(
	'LOG_ACL_ADD_USER_GLOBAL_U_'		=> '<strong>Lisäsi tai muokkasi käyttäjien käyttäjäoikeuksia</strong><br />» %s',
	'LOG_ACL_ADD_GROUP_GLOBAL_U_'		=> '<strong>Lisäsi tai muokkasi ryhmien käyttäjäoikeuksia</strong><br />» %s',
	'LOG_ACL_ADD_USER_GLOBAL_M_'		=> '<strong>Lisäsi tai muokkasi käyttäjien yleisvalvojan oikeuksia</strong><br />» %s',
	'LOG_ACL_ADD_GROUP_GLOBAL_M_'		=> '<strong>Lisäsi tai muokkasi ryhmien yleisvalvojan oikeuksia</strong><br />» %s',
	'LOG_ACL_ADD_USER_GLOBAL_A_'		=> '<strong>Lisäsi tai muokkasi käyttäjien ylläpitäjän oikeuksia</strong><br />» %s',
	'LOG_ACL_ADD_GROUP_GLOBAL_A_'		=> '<strong>Lisäsi tai muokkasi ryhmien ylläpitäjän oikeuksia</strong><br />» %s',

	'LOG_ACL_ADD_ADMIN_GLOBAL_A_'		=> '<strong>Lisäsi tai muokkasi ylläpitäjiä</strong><br />» %s',
	'LOG_ACL_ADD_MOD_GLOBAL_M_'			=> '<strong>Lisäsi tai muokkasi yleisvalvojia</strong><br />» %s',

	'LOG_ACL_ADD_USER_LOCAL_F_'			=> '<strong>Lisäsi tai muokkasi käyttäjien pääsyä alueille</strong> %1$s<br />» %2$s',
	'LOG_ACL_ADD_USER_LOCAL_M_'			=> '<strong>Lisäsi tai muokkasi käyttäjien alueen valvojan oikeuksia</strong> alueilla %1$s<br />» %2$s',
	'LOG_ACL_ADD_GROUP_LOCAL_F_'		=> '<strong>Lisäsi tai muokkasi ryhmien pääsyä alueille</strong> %1$s<br />» %2$s',
	'LOG_ACL_ADD_GROUP_LOCAL_M_'		=> '<strong>Lisäsi tai muokkasi ryhmien alueen valvojan oikeuksia</strong> alueilla %1$s<br />» %2$s',

	'LOG_ACL_ADD_MOD_LOCAL_M_'			=> '<strong>Lisäsi tai muokkasi valvojia</strong> alueilla %1$s<br />» %2$s',
	'LOG_ACL_ADD_FORUM_LOCAL_F_'		=> '<strong>Lisäsi tai muokkasi keskustelualueen oikeuksia</strong> alueilla %1$s<br />» %2$s',

	'LOG_ACL_DEL_ADMIN_GLOBAL_A_'		=> '<strong>Poisti ylläpitäjiä</strong><br />» %s',
	'LOG_ACL_DEL_MOD_GLOBAL_M_'			=> '<strong>Poisti yleisvalvojia</strong><br />» %s',
	'LOG_ACL_DEL_MOD_LOCAL_M_'			=> '<strong>Poisti valvojia</strong> alueilta %1$s<br />» %2$s',
	'LOG_ACL_DEL_FORUM_LOCAL_F_'		=> '<strong>Poisti käyttäjien/ryhmien oikeudet</strong> alueilta %1$s<br />» %2$s',

	'LOG_ACL_TRANSFER_PERMISSIONS'		=> '<strong>Siirsi oikeudet käyttäjältä</strong><br />» %s',
	'LOG_ACL_RESTORE_PERMISSIONS'		=> '<strong>Palautti omat oikeutensa käytettyään käyttäjän oikeuksia</strong><br />» %s',

	'LOG_ADMIN_AUTH_FAIL'		=> '<strong>Epäonnistunut kirjautuminen ylläpitoon</strong>',
	'LOG_ADMIN_AUTH_SUCCESS'	=> '<strong>Onnistunut kirjautuminen ylläpitoon</strong>',

	'LOG_ATTACHMENTS_DELETED'	=> '<strong>Poisti käyttäjien liitetiedostoja</strong><br />» %s',

	'LOG_ATTACH_EXT_ADD'		=> '<strong>Lisäsi tai muokkasi liitetiedoston tunnistetta</strong><br />» %s',
	'LOG_ATTACH_EXT_DEL'		=> '<strong>Poisti liitetiedoston tunnisteen</strong><br />» %s',
	'LOG_ATTACH_EXT_UPDATE'		=> '<strong>Päivitti liitetiedoston tunnisteen</strong><br />» %s',
	'LOG_ATTACH_EXTGROUP_ADD'	=> '<strong>Lisäsi tunnisteryhmän</strong><br />» %s',
	'LOG_ATTACH_EXTGROUP_EDIT'	=> '<strong>Muokkasi tunnisteryhmää</strong><br />» %s',
	'LOG_ATTACH_EXTGROUP_DEL'	=> '<strong>Poisti tunnisteryhmän</strong><br />» %s',
	'LOG_ATTACH_FILEUPLOAD'		=> '<strong>Orpo tiedosto liitetty viestiin</strong><br />» ID %1$d - %2$s',
	'LOG_ATTACH_ORPHAN_DEL'		=> '<strong>Orvot tiedostot poistettu</strong><br />» %s',

	'LOG_BAN_EXCLUDE_USER'	=> '<strong>Vapautti käyttäjän porttikiellosta</strong> syynä ”<em>%1$s</em>”<br />» %2$s',
	'LOG_BAN_EXCLUDE_IP'	=> '<strong>Vapautti IP-osoitteen porttikiellosta</strong> syynä ”<em>%1$s</em>”<br />» %2$s',
	'LOG_BAN_EXCLUDE_EMAIL' => '<strong>Vapautti sähköpostiosoitteen porttikiellosta</strong> syynä ”<em>%1$s</em>”<br />» %2$s',
	'LOG_BAN_USER'			=> '<strong>Antoi porttikiellon käyttäjälle</strong> syynä ”<em>%1$s</em>”<br />» %2$s',
	'LOG_BAN_IP'			=> '<strong>Antoi porttikiellon IP-osoitteelle</strong> syynä ”<em>%1$s</em>”<br />» %2$s',
	'LOG_BAN_EMAIL'			=> '<strong>Antoi porttikiellon sähköpostiosoitteelle</strong> syynä ”<em>%1$s</em>”<br />» %2$s',
	'LOG_UNBAN_USER'		=> '<strong>Poisti porttikiellon käyttäjältä</strong><br />» %s',
	'LOG_UNBAN_IP'			=> '<strong>Poisti porttikiellon IP-osoitteelta</strong><br />» %s',
	'LOG_UNBAN_EMAIL'		=> '<strong>Poisti porttikiellon sähköpostiosoitteelta</strong><br />» %s',

	'LOG_BBCODE_ADD'		=> '<strong>Lisäsi uuden BBCoden</strong><br />» %s',
	'LOG_BBCODE_EDIT'		=> '<strong>Muokkasi BBCodea</strong><br />» %s',
	'LOG_BBCODE_DELETE'		=> '<strong>Poisti BBCoden</strong><br />» %s',
	'LOG_BBCODE_CONFIGURATION_ERROR'	=> '<strong>Virhe BBCoden asetuksia määritettäessä</strong>: %1$s<br />» %2$s',

	'LOG_BOT_ADDED'		=> '<strong>Uusi botti lisätty</strong><br />» %s',
	'LOG_BOT_DELETE'	=> '<strong>Poisti botin</strong><br />» %s',
	'LOG_BOT_UPDATED'	=> '<strong>Päivitti olemassa olevan botin</strong><br />» %s',

	'LOG_CLEAR_ADMIN'		=> '<strong>Tyhjensi ylläpitäjien lokin</strong>',
	'LOG_CLEAR_CRITICAL'	=> '<strong>Tyhjensi virhelokin</strong>',
	'LOG_CLEAR_MOD'			=> '<strong>Tyhjensi valvojien lokin</strong>',
	'LOG_CLEAR_USER'		=> '<strong>Tyhjensi käyttäjälokin</strong><br />» %s',
	'LOG_CLEAR_USERS'		=> '<strong>Tyhjensi käyttäjien lokin</strong>',

	'LOG_CONFIG_ATTACH'			=> '<strong>Muutti liitetiedostojen asetuksia</strong>',
	'LOG_CONFIG_AUTH'			=> '<strong>Muutti tunnistautumisen asetuksia</strong>',
	'LOG_CONFIG_AVATAR'			=> '<strong>Muutti avatar-asetuksia</strong>',
	'LOG_CONFIG_COOKIE'			=> '<strong>Muutti evästeiden asetuksia</strong>',
	'LOG_CONFIG_EMAIL'			=> '<strong>Muutti sähköpostiasetuksia</strong>',
	'LOG_CONFIG_FEATURES'		=> '<strong>Muutti keskustelufoorumin ominaisuuksia</strong>',
	'LOG_CONFIG_LOAD'			=> '<strong>Muutti kuormituksen asetuksia</strong>',
	'LOG_CONFIG_MESSAGE'		=> '<strong>Muutti yksityisviestien asetuksia</strong>',
	'LOG_CONFIG_POST'			=> '<strong>Muutti viestien lähettämisen asetuksia</strong>',
	'LOG_CONFIG_REGISTRATION'	=> '<strong>Muutti rekisteröitymisen asetuksia</strong>',
	'LOG_CONFIG_FEED'			=> '<strong>Muutti syötteiden asetuksia</strong>',
	'LOG_CONFIG_SEARCH'			=> '<strong>Muutti hakutoiminnon asetuksia</strong>',
	'LOG_CONFIG_SECURITY'		=> '<strong>Muutti tietoturva-asetuksia</strong>',
	'LOG_CONFIG_SERVER'			=> '<strong>Muutti palvelimen asetuksia</strong>',
	'LOG_CONFIG_SETTINGS'		=> '<strong>Muutti keskustelufoorumin asetuksia</strong>',
	'LOG_CONFIG_SIGNATURE'		=> '<strong>Muutti allekirjoituksen asetuksia</strong>',
	'LOG_CONFIG_VISUAL'			=> '<strong>Muutti roskapostibottien torjunnan asetuksia</strong>',

	'LOG_APPROVE_TOPIC'			=> '<strong>Hyväksyi viestiketjun</strong><br />» %s',
	'LOG_BUMP_TOPIC'			=> '<strong>Käyttäjä tönäisi omaa viestiketjuaan</strong><br />» %s',
	'LOG_DELETE_POST'			=> '<strong>Poisti viestin ”%1$s”, jonka oli kirjoittanut ”%2$s”, seuraavasta syystä</strong><br />» %3$s',
	'LOG_DELETE_SHADOW_TOPIC'	=> '<strong>Poisti varjoviestiketjun</strong><br />» %s',
	'LOG_DELETE_TOPIC'			=> '<strong>Poisti viestiketjun ”%1$s”, jonka oli kirjoittanut ”%2$s”, seuraavasta syystä</strong><br />» %3$s',
	'LOG_FORK'					=> '<strong>Kopioi viestiketjun</strong><br />» alueelta %s',
	'LOG_LOCK'					=> '<strong>Lukitsi viestiketjun</strong><br />» %s',
	'LOG_LOCK_POST'				=> '<strong>Lukitsi viestin</strong><br />» %s',
	'LOG_MERGE'					=> '<strong>Yhdisti viestit</strong> viestiketjuun<br />» %s',
	'LOG_MOVE'					=> '<strong>Siirsi viestiketjun</strong><br />» alueelta %1$s alueelle %2$s',
	'LOG_MOVED_TOPIC'			=> '<strong>Siirsi viestiketjun</strong><br />» %s',
	'LOG_PM_REPORT_CLOSED'		=> '<strong>Sulki yksityisviestin raportin</strong><br />» %s',
	'LOG_PM_REPORT_DELETED'		=> '<strong>Poisti yksityisviestin raportin</strong><br />» %s',
	'LOG_POST_APPROVED'			=> '<strong>Hyväksyi viestin</strong><br />» %s',
	'LOG_POST_DISAPPROVED'		=> '<strong>Hylkäsi viestin ”%1$s”, jonka oli kirjoittanut ”%3$s”, seuraavasta syystä</strong><br />» %2$s',
	'LOG_POST_EDITED'			=> '<strong>Muokkasi viestiä ”%1$s”, jonka oli kirjoittanut ”%2$s”, seuraavasta syystä</strong><br />» %3$s',
	'LOG_POST_RESTORED'			=> '<strong>Palautti viestin</strong><br />» %s',
	'LOG_REPORT_CLOSED'			=> '<strong>Sulki raportin</strong><br />» %s',
	'LOG_REPORT_DELETED'		=> '<strong>Poisti raportin</strong><br />» %s',
	'LOG_RESTORE_TOPIC'			=> '<strong>Palautti viestiketjun ”%1$s”, jonka oli kirjoittanut</strong><br />» %2$s',
	'LOG_SOFTDELETE_POST'		=> '<strong>Piilotti viestin ”%1$s”, jonka oli kirjoittanut ”%2$s”, seuraavasta syystä</strong><br />» %3$s',
	'LOG_SOFTDELETE_TOPIC'		=> '<strong>Piilotti viestiketjun ”%1$s”, jonka oli kirjoittanut ”%2$s”, seuraavasta syystä</strong><br />» %3$s',
	'LOG_SPLIT_DESTINATION'		=> '<strong>Siirsi jaetut viestit</strong><br />» viestiketjuun %s',
	'LOG_SPLIT_SOURCE'			=> '<strong>Jakoi viestit</strong><br />» viestiketjusta %s',

	'LOG_TOPIC_APPROVED'		=> '<strong>Hyväksyi viestiketjun</strong><br />» %s',
	'LOG_TOPIC_RESTORED'		=> '<strong>Palautti viestiketjun</strong><br />» %s',
	'LOG_TOPIC_DISAPPROVED'		=> '<strong>Hylkäsi viestiketjun ”%1$s”, jonka oli kirjoittanut ”%3$s”, seuraavasta syystä</strong><br />» %2$s',
	'LOG_TOPIC_RESYNC'			=> '<strong>Synkronoi viestiketjun laskurit</strong><br />» %s',
	'LOG_TOPIC_TYPE_CHANGED'	=> '<strong>Vaihtoi viestiketjun tyyppiä</strong><br />» %s',
	'LOG_UNLOCK'				=> '<strong>Poisti viestiketjun lukituksen</strong><br />» %s',
	'LOG_UNLOCK_POST'			=> '<strong>Poisti viestin lukituksen</strong><br />» %s',
	'LOG_VERSION_CHECK_FAIL'	=> '<strong>Versiotarkistus epäonnistui</strong>',

	'LOG_DISALLOW_ADD'		=> '<strong>Lisäsi sallimattoman käyttäjätunnuksen</strong><br />» %s',
	'LOG_DISALLOW_DELETE'	=> '<strong>Poisti sallimattoman käyttäjätunnuksen</strong>',

	'LOG_DB_BACKUP'			=> '<strong>Tietokannan varmuuskopio</strong>',
	'LOG_DB_DELETE'			=> '<strong>Poisti tietokannan varmuuskopion</strong>',
	'LOG_DB_RESTORE'		=> '<strong>Palautti tietokannan varmuuskopion</strong>',

	'LOG_DOWNLOAD_EXCLUDE_IP'	=> '<strong>Sulki IP:n/isäntänimen pois latauslistasta</strong><br />» %s',
	'LOG_DOWNLOAD_IP'			=> '<strong>Lisäsi IP:n/isäntänimen latauslistaan</strong><br />» %s',
	'LOG_DOWNLOAD_REMOVE_IP'	=> '<strong>Poisti IP:n/isäntänimen latauslistasta</strong><br />» %s',

	'LOG_ERROR_JABBER'		=> '<strong>Jabber-virhe</strong><br />» %s',
	'LOG_ERROR_EMAIL'		=> '<strong>Sähköpostivirhe</strong><br />» %s',
	'LOG_ERROR_CAPTCHA'		=> '<strong>CAPTCHA-virhe</strong><br />» %s',

	'LOG_FORUM_ADD'							=> '<strong>Loi uuden alueen</strong><br />» %s',
	'LOG_FORUM_COPIED_PERMISSIONS'			=> '<strong>Kopioi alueen oikeudet</strong> alueelta %1$s<br />» %2$s',
	'LOG_FORUM_DEL_FORUM'					=> '<strong>Poisti alueen</strong><br />» %s',
	'LOG_FORUM_DEL_FORUMS'					=> '<strong>Poisti alueen ja sen sisäalueet</strong><br />» %s',
	'LOG_FORUM_DEL_MOVE_FORUMS'				=> '<strong>Poisti alueen ja siirsi sisäalueet</strong> alueelle %1$s<br />» %2$s',
	'LOG_FORUM_DEL_MOVE_POSTS'				=> '<strong>Poisti alueen ja siirsi viestit </strong> alueelle %1$s<br />» %2$s',
	'LOG_FORUM_DEL_MOVE_POSTS_FORUMS'		=> '<strong>Poisti alueen ja sen sisäalueet, viestit siirretty</strong> alueelle %1$s<br />» %2$s',
	'LOG_FORUM_DEL_MOVE_POSTS_MOVE_FORUMS'	=> '<strong>Poisti alueen ja siirsi viestit</strong> alueelle %1$s <strong>ja sisäalueet</strong> alueelle %2$s<br />» %3$s',
	'LOG_FORUM_DEL_POSTS'					=> '<strong>Poisti alueen ja kaikki viestit</strong><br />» %s',
	'LOG_FORUM_DEL_POSTS_FORUMS'			=> '<strong>Poisti alueen, viestit ja sisäalueet</strong><br />» %s',
	'LOG_FORUM_DEL_POSTS_MOVE_FORUMS'		=> '<strong>Poisti alueen ja viestit. Sisäalueet siirretty</strong> alueelle %1$s<br />» %2$s',
	'LOG_FORUM_EDIT'						=> '<strong>Muokkasi alueen tietoja</strong><br />» %s',
	'LOG_FORUM_MOVE_DOWN'					=> '<strong>Siirsi alueen</strong> %1$s <strong>alueen</strong> %2$s alapuolelle',
	'LOG_FORUM_MOVE_UP'						=> '<strong>Siirsi alueen</strong> %1$s <strong>alueen</strong> %2$s yläpuolelle',
	'LOG_FORUM_SYNC'						=> '<strong>Synkronoi alueen</strong><br />» %s',

	'LOG_GENERAL_ERROR'	=> '<strong>Yleinen virhe</strong>: %1$s <br />» %2$s',

	'LOG_GROUP_CREATED'		=> '<strong>Loi uuden ryhmän</strong><br />» %s',
	'LOG_GROUP_DEFAULTS'	=> '<strong>Ryhmä ”%1$s” tehtiin jäsenten oletusryhmäksi</strong><br />» %2$s',
	'LOG_GROUP_DELETE'		=> '<strong>Poisti ryhmän</strong><br />» %s',
	'LOG_GROUP_DEMOTED'		=> '<strong>Ryhmän johtajia alennettu ryhmässä</strong> %1$s<br />» %2$s',
	'LOG_GROUP_PROMOTED'	=> '<strong>Jäseniä ylennetty ryhmän johtajiksi ryhmässä</strong> %1$s<br />» %2$s',
	'LOG_GROUP_REMOVE'		=> '<strong>Jäseniä poistettu ryhmästä</strong> %1$s<br />» %2$s',
	'LOG_GROUP_UPDATED'		=> '<strong>Ryhmän tiedot päivitetty</strong><br />» %s',
	'LOG_MODS_ADDED'		=> '<strong>Lisäsi uusia johtajia ryhmään</strong> %1$s<br />» %2$s',
	'LOG_USERS_ADDED'		=> '<strong>Lisäsi uusia jäseniä ryhmään</strong> %1$s<br />» %2$s',
	'LOG_USERS_APPROVED'	=> '<strong>Hyväksyi käyttäjiä ryhmään</strong> %1$s<br />» %2$s',
	'LOG_USERS_PENDING'		=> '<strong>Käyttäjät pyysivät liittymistä ryhmään ”%1$s” ja tarvitsevat hyväksynnän</strong><br />» %2$s',

	'LOG_IMAGE_GENERATION_ERROR'	=> '<strong>Kuvan luonnissa tapahtui virhe</strong><br />» Virhe tiedostossa %1$s rivillä %2$s: %3$s',

	'LOG_INACTIVE_ACTIVATE'	=> '<strong>Aktivoi aktivoimattomat käyttäjät</strong><br />» %s',
	'LOG_INACTIVE_DELETE'	=> '<strong>Poisti aktivoimattomat käyttäjät</strong><br />» %s',
	'LOG_INACTIVE_REMIND'	=> '<strong>Lähetti muistutussähköpostit aktivoimattomille käyttäjille</strong><br />» %s',
	'LOG_INSTALL_CONVERTED'	=> '<strong>Muunsi keskustelufoorumin ohjelmistosta %1$s ohjelmistoon phpBB %2$s</strong>',
	'LOG_INSTALL_INSTALLED'	=> '<strong>Asensi phpBB-version %s</strong>',

	'LOG_IP_BROWSER_FORWARDED_CHECK'	=> '<strong>Istunnon IP/selain/X_FORWARDED_FOR-tarkistus epäonnistui</strong><br />»Käyttäjän IP-osoitetta ”<em>%1$s</em>” verrattiin istunnon IP-osoitteeseen ”<em>%2$s</em>”, käyttäjän selaintunnistetta ”<em>%3$s</em>” istunnon selaintunnisteeseen ”<em>%4$s</em>” ja käyttäjän X_FORWARDED_FOR-merkkijonoa ”<em>%5$s</em>” istunnon X_FORWARDED_FOR-merkkijonoon ”<em>%6$s</em>”.',

	'LOG_JAB_CHANGED'			=> '<strong>Jabber-tiliä muutettu</strong>',
	'LOG_JAB_PASSCHG'			=> '<strong>Jabber-salasana muutettu</strong>',
	'LOG_JAB_REGISTER'			=> '<strong>Jabber-tili rekisteröity</strong>',
	'LOG_JAB_SETTINGS_CHANGED'	=> '<strong>Jabber-asetuksia muutettu</strong>',

	'LOG_LANGUAGE_PACK_DELETED'		=> '<strong>Poisti kielipaketin</strong><br />» %s',
	'LOG_LANGUAGE_PACK_INSTALLED'	=> '<strong>Asensi kielipaketin</strong><br />» %s',
	'LOG_LANGUAGE_PACK_UPDATED'		=> '<strong>Päivitti kielipaketin tiedot</strong><br />» %s',
	'LOG_LANGUAGE_FILE_REPLACED'	=> '<strong>Vaihtoi kielitiedoston</strong><br />» %s',
	'LOG_LANGUAGE_FILE_SUBMITTED'	=> '<strong>Lähetti kielitiedoston ja tallensi sen store-hakemistoon</strong><br />» %s',

	'LOG_MASS_EMAIL'		=> '<strong>Lähetti joukkosähköpostin</strong><br />» %s',

	'LOG_MCP_CHANGE_POSTER'	=> '<strong>Vaihtoi viestin kirjoittajaa viestiketjussa ”%1$s”</strong><br />» käyttäjästä %2$s käyttäjäksi %3$s',

	'LOG_MODULE_DISABLE'	=> '<strong>Moduuli on poistettu käytöstä</strong><br />» %s',
	'LOG_MODULE_ENABLE'		=> '<strong>Moduuli otettu käyttöön</strong><br />» %s',
	'LOG_MODULE_MOVE_DOWN'	=> '<strong>Moduuli on siirretty alaspäin</strong><br />» %1$s moduulin %2$s alapuolelle',
	'LOG_MODULE_MOVE_UP'	=> '<strong>Moduuli on siirretty ylöspäin</strong><br />» %1$s moduulin %2$s yläpuolelle',
	'LOG_MODULE_REMOVED'	=> '<strong>Poisti moduulin</strong><br />» %s',
	'LOG_MODULE_ADD'		=> '<strong>Lisäsi moduulin</strong><br />» %s',
	'LOG_MODULE_EDIT'		=> '<strong>Muokkasi moduulia</strong><br />» %s',

	'LOG_A_ROLE_ADD'		=> '<strong>Lisäsi ylläpitäjän roolin</strong><br />» %s',
	'LOG_A_ROLE_EDIT'		=> '<strong>Muokkasi ylläpitäjän roolia</strong><br />» %s',
	'LOG_A_ROLE_REMOVED'	=> '<strong>Poisti ylläpitäjän roolin</strong><br />» %s',
	'LOG_F_ROLE_ADD'		=> '<strong>Lisäsi alueen roolin</strong><br />» %s',
	'LOG_F_ROLE_EDIT'		=> '<strong>Muokkasi alueen roolia</strong><br />» %s',
	'LOG_F_ROLE_REMOVED'	=> '<strong>Poisti alueen roolin</strong><br />» %s',
	'LOG_M_ROLE_ADD'		=> '<strong>Lisäsi valvojan roolin</strong><br />» %s',
	'LOG_M_ROLE_EDIT'		=> '<strong>Muokkasi valvojan roolia</strong><br />» %s',
	'LOG_M_ROLE_REMOVED'	=> '<strong>Poisti valvojan roolin</strong><br />» %s',
	'LOG_U_ROLE_ADD'		=> '<strong>Lisäsi käyttäjän roolin</strong><br />» %s',
	'LOG_U_ROLE_EDIT'		=> '<strong>Muokkasi käyttäjän roolia</strong><br />» %s',
	'LOG_U_ROLE_REMOVED'	=> '<strong>Poisti käyttäjän roolin</strong><br />» %s',

	'LOG_PLUPLOAD_TIDY_FAILED'		=> '<strong>Hakemistoa %1$s ei voi avata siivousta varten, tarkista oikeudet.</strong><br />Poikkeus: %2$s<br />Jäljitys: %3$s',

	'LOG_PROFILE_FIELD_ACTIVATE'	=> '<strong>Aktivoi profiilikentän</strong><br />» %s',
	'LOG_PROFILE_FIELD_CREATE'		=> '<strong>Lisäsi profiilikentän</strong><br />» %s',
	'LOG_PROFILE_FIELD_DEACTIVATE'	=> '<strong>Poisti profiilikentän käytöstä</strong><br />» %s',
	'LOG_PROFILE_FIELD_EDIT'		=> '<strong>Muutti profiilikenttää</strong><br />» %s',
	'LOG_PROFILE_FIELD_REMOVED'		=> '<strong>Poisti profiilikentän</strong><br />» %s',

	'LOG_PRUNE'					=> '<strong>Siivosi keskustelualueet</strong><br />» %s',
	'LOG_AUTO_PRUNE'			=> '<strong>Siivosi keskustelualueet automaattisesti</strong><br />» %s',
	'LOG_PRUNE_SHADOW'		=> '<strong>Varjoviestiketjut siivottu automaattisesti</strong><br />» %s',
	'LOG_PRUNE_USER_DEAC'		=> '<strong>Käyttäjien aktivointi poistettu</strong><br />» %s',
	'LOG_PRUNE_USER_DEL_DEL'	=> '<strong>Käyttäjiä siivottu ja viestejä poistettu</strong><br />» %s',
	'LOG_PRUNE_USER_DEL_ANON'	=> '<strong>Käyttäjiä siivottu ja viestit jätetty</strong><br />» %s',

	'LOG_PURGE_CACHE'			=> '<strong>Tyhjensi välimuistin</strong>',
	'LOG_PURGE_SESSIONS'		=> '<strong>Tyhjensi istunnot</strong>',

	'LOG_RANK_ADDED'		=> '<strong>Lisäsi uuden arvonimen</strong><br />» %s',
	'LOG_RANK_REMOVED'		=> '<strong>Poisti arvonimen</strong><br />» %s',
	'LOG_RANK_UPDATED'		=> '<strong>Päivitti arvonimen</strong><br />» %s',

	'LOG_REASON_ADDED'		=> '<strong>Lisäsi raportin ja hylkäyksen syyn</strong><br />» %s',
	'LOG_REASON_REMOVED'	=> '<strong>Poisti raportin ja hylkäyksen syyn</strong><br />» %s',
	'LOG_REASON_UPDATED'	=> '<strong>Päivitti raportin ja hylkäyksen syyn</strong><br />» %s',

	'LOG_REFERER_INVALID'		=> '<strong>Viittaajan varmennus epäonnistui</strong><br />»Viittaaja oli ”<em>%1$s</em>”. Pyyntö hylättiin ja istunto lopetettiin.',
	'LOG_RESET_DATE'			=> '<strong>Nollasi keskustelufoorumin aloituspäivämäärän</strong>',
	'LOG_RESET_ONLINE'			=> '<strong>Nollasi suurimman koskaan paikalla olleen käyttäjämäärän</strong>',
	'LOG_RESYNC_FILES_STATS'	=> '<strong>Synkronoi tiedostojen tilastot</strong>',
	'LOG_RESYNC_POSTCOUNTS'		=> '<strong>Synkronoi käyttäjien viestien määrän</strong>',
	'LOG_RESYNC_POST_MARKING'	=> '<strong>Synkronoi pisteistetyt viestiketjut</strong>',
	'LOG_RESYNC_STATS'			=> '<strong>Synkronoi viestien, viestiketjujen ja käyttäjien tilastot</strong>',

	'LOG_SEARCH_INDEX_CREATED'	=> '<strong>Loi hakuindeksin kohteelle</strong><br />» %s',
	'LOG_SEARCH_INDEX_REMOVED'	=> '<strong>Poisti hakuindeksin kohteelta</strong><br />» %s',
	'LOG_SPHINX_ERROR'			=> '<strong>Sphinx-virhe</strong><br />» %s',

	'LOG_SPAMHAUS_OPEN_RESOLVER'		=> 'Spamhaus ei salli kyselyjä avoimen nimipalvelimen (open resolver) kautta. Mustan listan tarkistus on poistettu käytöstä. Lisätietoja: https://www.spamhaus.com/product/help-for-spamhaus-public-mirror-users/.',
	'LOG_SPAMHAUS_VOLUME_LIMIT'			=> 'Spamhausin kyselymäärän raja on ylittynyt. Mustan listan tarkistus on poistettu käytöstä. Lisätietoja: https://www.spamhaus.com/product/help-for-spamhaus-public-mirror-users/.',

	'LOG_STYLE_ADD'				=> '<strong>Lisäsi uuden tyylin</strong><br />» %s',
	'LOG_STYLE_DELETE'			=> '<strong>Poisti tyylin</strong><br />» %s',
	'LOG_STYLE_EDIT_DETAILS'	=> '<strong>Muokkasi tyyliä</strong><br />» %s',
	'LOG_STYLE_EXPORT'			=> '<strong>Vei tyylin</strong><br />» %s',

	// @deprecated 3.1
	'LOG_TEMPLATE_ADD_DB'			=> '<strong>Lisäsi uuden mallipohjapaketin tietokantaan</strong><br />» %s',
	// @deprecated 3.1
	'LOG_TEMPLATE_ADD_FS'			=> '<strong>Lisäsi uuden mallipohjapaketin tiedostojärjestelmään</strong><br />» %s',
	'LOG_TEMPLATE_CACHE_CLEARED'	=> '<strong>Poisti mallipohjapaketin <em>%1$s</em> mallipohjatiedostojen välimuistiversiot</strong><br />» %2$s',
	'LOG_TEMPLATE_DELETE'			=> '<strong>Poisti mallipohjapaketin</strong><br />» %s',
	'LOG_TEMPLATE_EDIT'				=> '<strong>Muokkasi mallipohjapakettia <em>%1$s</em></strong><br />» %2$s',
	'LOG_TEMPLATE_EDIT_DETAILS'		=> '<strong>Muokkasi mallipohjan tietoja</strong><br />» %s',
	'LOG_TEMPLATE_EXPORT'			=> '<strong>Vei mallipohjapaketin</strong><br />» %s',
	// @deprecated 3.1
	'LOG_TEMPLATE_REFRESHED'		=> '<strong>Päivitti mallipohjapaketin</strong><br />» %s',

	// @deprecated 3.1
	'LOG_THEME_ADD_DB'			=> '<strong>Lisäsi uuden teeman tietokantaan</strong><br />» %s',
	// @deprecated 3.1
	'LOG_THEME_ADD_FS'			=> '<strong>Lisäsi uuden teeman tiedostojärjestelmään</strong><br />» %s',
	'LOG_THEME_DELETE'			=> '<strong>Poisti teeman</strong><br />» %s',
	'LOG_THEME_EDIT_DETAILS'	=> '<strong>Muokkasi teeman tietoja</strong><br />» %s',
	'LOG_THEME_EDIT'			=> '<strong>Muokkasi teemaa <em>%1$s</em></strong>',
	'LOG_THEME_EDIT_FILE'		=> '<strong>Muokkasi teemaa <em>%1$s</em></strong><br />» Muokkasi tiedostoa <em>%2$s</em>',
	'LOG_THEME_EXPORT'			=> '<strong>Vei teeman</strong><br />» %s',
	// @deprecated 3.1
	'LOG_THEME_REFRESHED'		=> '<strong>Päivitti teeman</strong><br />» %s',

	'LOG_UPDATE_DATABASE'	=> '<strong>Päivitti tietokannan versiosta %1$s versioon %2$s</strong>',
	'LOG_UPDATE_PHPBB'		=> '<strong>Päivitti phpBB:n versiosta %1$s versioon %2$s</strong>',

	'LOG_USER_ACTIVE'		=> '<strong>Aktivoi käyttäjän</strong><br />» %s',
	'LOG_USER_BAN_USER'		=> '<strong>Antoi porttikiellon käyttäjälle käyttäjien hallinnasta</strong> syynä ”<em>%1$s</em>”<br />» %2$s',
	'LOG_USER_BAN_IP'		=> '<strong>Antoi porttikiellon IP-osoitteelle käyttäjien hallinnasta</strong> syynä ”<em>%1$s</em>”<br />» %2$s',
	'LOG_USER_BAN_EMAIL'	=> '<strong>Antoi porttikiellon sähköpostiosoitteelle käyttäjien hallinnasta</strong> syynä ”<em>%1$s</em>”<br />» %2$s',
	'LOG_USER_DELETED'		=> '<strong>Poisti käyttäjän</strong><br />» %s',
	'LOG_USER_DEL_ATTACH'	=> '<strong>Poisti kaikki käyttäjän lähettämät liitetiedostot</strong><br />» %s',
	'LOG_USER_DEL_AVATAR'	=> '<strong>Poisti käyttäjän avatarin</strong><br />» %s',
	'LOG_USER_DEL_OUTBOX'	=> '<strong>Tyhjensi käyttäjän Lähtevät-kansion</strong><br />» %s',
	'LOG_USER_DEL_POSTS'	=> '<strong>Poisti kaikki käyttäjän tekemät viestit</strong><br />» %s',
	'LOG_USER_DEL_SIG'		=> '<strong>Poisti käyttäjän allekirjoituksen</strong><br />» %s',
	'LOG_USER_INACTIVE'		=> '<strong>Poisti käyttäjän aktivoinnin</strong><br />» %s',
	'LOG_USER_MOVE_POSTS'	=> '<strong>Siirsi käyttäjän viestit</strong><br />» käyttäjän ”%1$s” viestit alueelle ”%2$s”',
	'LOG_USER_NEW_PASSWORD'	=> '<strong>Vaihtoi käyttäjän salasanan</strong><br />» %s',
	'LOG_USER_REACTIVATE'	=> '<strong>Pakotti käyttäjän aktivoimaan tilinsä uudelleen</strong><br />» %s',
	'LOG_USER_REMOVED_NR'	=> '<strong>Poisti käyttäjältä vastikään rekisteröityneen merkinnän</strong><br />» %s',

	'LOG_USER_UPDATE_EMAIL'	=> '<strong>Käyttäjä ”%1$s” vaihtoi sähköpostiosoitetta</strong><br />» osoitteesta ”%2$s” osoitteeksi ”%3$s”',
	'LOG_USER_UPDATE_NAME'	=> '<strong>Vaihtoi käyttäjätunnusta</strong><br />» vanha ”%1$s” uusi ”%2$s”',
	'LOG_USER_USER_UPDATE'	=> '<strong>Päivitti käyttäjän tiedot</strong><br />» %s',

	'LOG_USER_ACTIVE_USER'		=> '<strong>Aktivoi käyttäjätilin</strong>',
	'LOG_USER_DEL_AVATAR_USER'	=> '<strong>Poisti käyttäjän avatarin</strong>',
	'LOG_USER_DEL_SIG_USER'		=> '<strong>Poisti käyttäjän allekirjoituksen</strong>',
	'LOG_USER_FEEDBACK'			=> '<strong>Lisäsi muistiinpanoja käyttäjästä</strong><br />» %s',
	'LOG_USER_GENERAL'			=> '<strong>Lisäsi merkinnän:</strong><br />» %s',
	'LOG_USER_INACTIVE_USER'	=> '<strong>Poisti käyttäjätilin aktivoinnin</strong>',
	'LOG_USER_LOCK'				=> '<strong>Käyttäjä lukitsi oman viestiketjunsa</strong><br />» %s',
	'LOG_USER_MOVE_POSTS_USER'	=> '<strong>Siirsi kaikki viestit alueelle</strong>» %s',
	'LOG_USER_REACTIVATE_USER'	=> '<strong>Pakotti käyttäjätilin uudelleenaktivoinnin</strong>',
	'LOG_USER_UNLOCK'			=> '<strong>Käyttäjä poisti oman viestiketjunsa lukituksen</strong><br />» %s',
	'LOG_USER_WARNING'			=> '<strong>Lisäsi varoituksen käyttäjälle</strong><br />» %s',
	'LOG_USER_WARNING_BODY'		=> '<strong>Tämä varoitus annettiin käyttäjälle</strong><br />» %s',

	'LOG_USER_GROUP_CHANGE'			=> '<strong>Käyttäjä vaihtoi oletusryhmäänsä</strong><br />» %s',
	'LOG_USER_GROUP_DEMOTE'			=> '<strong>Käyttäjä on alennettu ryhmän johtajasta</strong><br />» %s',
	'LOG_USER_GROUP_JOIN'			=> '<strong>Käyttäjä liittyi ryhmään</strong><br />» %s',
	'LOG_USER_GROUP_JOIN_PENDING'	=> '<strong>Käyttäjä liittyi ryhmään, mutta tarvitsee hyväksynnän</strong><br />» %s',
	'LOG_USER_GROUP_RESIGN'			=> '<strong>Käyttäjä erosi ryhmästä</strong><br />» %s',

	'LOG_WARNING_DELETED'		=> '<strong>Poisti käyttäjän varoituksen</strong><br />» %s',
	'LOG_WARNINGS_DELETED'		=> array(
		1 => '<strong>Poisti käyttäjän varoituksen</strong><br />» %1$s',
		2 => '<strong>Poisti käyttäjältä %2$d varoitusta</strong><br />» %1$s', // Example: '<strong>Deleted 2 user warnings</strong><br />» username'
	),
	'LOG_WARNINGS_DELETED_ALL'	=> '<strong>Poisti kaikki käyttäjän varoitukset</strong><br />» %s',

	'LOG_WORD_ADD'			=> '<strong>Lisäsi sensuroitavan sanan</strong><br />» %s',
	'LOG_WORD_DELETE'		=> '<strong>Poisti sensuroitavan sanan</strong><br />» %s',
	'LOG_WORD_EDIT'			=> '<strong>Muokkasi sensuroitavaa sanaa</strong><br />» %s',

	'LOG_EXT_ENABLE'	=> '<strong>Laajennus otettu käyttöön</strong><br />» %s',
	'LOG_EXT_DISABLE'	=> '<strong>Laajennus poistettu käytöstä</strong><br />» %s',
	'LOG_EXT_PURGE'		=> '<strong>Laajennuksen tiedot poistettu</strong><br />» %s',
	'LOG_EXT_UPDATE'	=> '<strong>Laajennus päivitetty</strong><br />» %s',
));
