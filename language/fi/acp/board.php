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

// Board Settings
$lang = array_merge($lang, array(
	'ACP_BOARD_SETTINGS_EXPLAIN'	=> 'Täällä voit määrittää keskustelufoorumisi perustoiminnan, antaa sille sopivan nimen ja kuvauksen sekä muun muassa säätää aikavyöhykkeen ja kielen oletusarvoja.',
	'BOARD_INDEX_TEXT'				=> 'Etusivun teksti',
	'BOARD_INDEX_TEXT_EXPLAIN'		=> 'Tämä teksti näytetään etusivuna keskustelufoorumin navigointipolussa. Jos tekstiä ei ole määritetty, oletuksena on ”Etusivu”.',
	'BOARD_STYLE'					=> 'Keskustelufoorumin tyyli',
	'CUSTOM_DATEFORMAT'				=> 'Mukautettu…',
	'DEFAULT_DATE_FORMAT'			=> 'Päivämäärän muoto',
	'DEFAULT_DATE_FORMAT_EXPLAIN'	=> 'Syntaksi on sama kuin PHP:n <a href="https://www.php.net/manual/datetime.format.php">date-funktioissa</a>.',
	'DEFAULT_LANGUAGE'				=> 'Oletuskieli',
	'DEFAULT_STYLE'					=> 'Oletustyyli',
	'DEFAULT_STYLE_EXPLAIN'			=> 'Uusien käyttäjien oletustyyli.',
	'DISABLE_BOARD'					=> 'Poista keskustelufoorumi käytöstä',
	'DISABLE_BOARD_EXPLAIN'			=> 'Tämä sulkee keskustelufoorumin käyttäjiltä, jotka eivät ole ylläpitäjiä tai valvojia. Voit halutessasi antaa myös lyhyen (255 merkin) viestin näytettäväksi.',
	'DISPLAY_LAST_SUBJECT'			=> 'Näytä viimeksi lisätyn viestin otsikko aluelistassa',
	'DISPLAY_LAST_SUBJECT_EXPLAIN'	=> 'Viimeksi lisätyn viestin otsikko näytetään aluelistassa linkkinä viestiin. Otsikoita ei näytetä salasanalla suojatuilta alueilta eikä alueilta, joihin käyttäjällä ei ole lukuoikeutta.',
	'DISPLAY_UNAPPROVED_POSTS'		=> 'Näytä hyväksymättömät viestit kirjoittajalle',
	'DISPLAY_UNAPPROVED_POSTS_EXPLAIN'	=> 'Kirjoittaja näkee hyväksymättömät viestit. Tämä ei koske vierailijoiden kirjoittamia viestejä.',
	'GUEST_STYLE'					=> 'Vierailijan tyyli',
	'GUEST_STYLE_EXPLAIN'			=> 'Keskustelufoorumin tyyli vierailijoille.',
	'OVERRIDE_STYLE'				=> 'Ohita käyttäjän asettama tyyli',
	'OVERRIDE_STYLE_EXPLAIN'		=> 'Korvaa käyttäjän (ja vierailijan) tyylin ”Oletustyyli”-kohdassa määritetyllä tyylillä.',
	'SITE_DESC'						=> 'Sivuston kuvaus',
	'SITE_HOME_TEXT'				=> 'Pääsivuston teksti',
	'SITE_HOME_TEXT_EXPLAIN'		=> 'Tämä teksti näytetään linkkinä verkkosivustosi kotisivulle keskustelufoorumin navigointipolussa. Jos tekstiä ei ole määritetty, oletuksena on ”Kotisivu”.',
	'SITE_HOME_URL'					=> 'Pääsivuston URL-osoite',
	'SITE_HOME_URL_EXPLAIN'			=> 'Jos määritetty, tähän osoitteeseen johtava linkki lisätään keskustelufoorumisi navigointipolun alkuun, ja keskustelufoorumin logo linkittyy tähän osoitteeseen keskustelufoorumin etusivun sijaan. Osoitteen on oltava absoluuttinen, esim. <samp>http://www.phpbb.com</samp>.',
	'SITE_NAME'						=> 'Sivuston nimi',
	'SYSTEM_TIMEZONE'				=> 'Vierailijan aikavyöhyke',
	'SYSTEM_TIMEZONE_EXPLAIN'			=> 'Aikavyöhyke, jota käytetään aikojen näyttämiseen käyttäjille, jotka eivät ole kirjautuneet sisään (vierailijat, botit). Sisäänkirjautuneet käyttäjät asettavat aikavyöhykkeensä rekisteröityessään ja voivat vaihtaa sen käyttäjän hallintapaneelissa.',
	'WARNINGS_EXPIRE'				=> 'Varoitusten kesto',
	'WARNINGS_EXPIRE_EXPLAIN'		=> 'Kuinka monta päivää annettu varoitus pysyy voimassa ennen kuin se poistetaan käyttäjän tiedoista. Aseta tähän 0 pitääksesi varoitukset pysyvinä.',
));

// Board Features
$lang = array_merge($lang, array(
	'ACP_BOARD_FEATURES_EXPLAIN'	=> 'Täällä voit ottaa käyttöön ja poistaa käytöstä useita keskustelufoorumin ominaisuuksia.',

	'ALLOW_ATTACHMENTS'			=> 'Salli liitetiedostot',
	'ALLOW_BIRTHDAYS'			=> 'Salli syntymäpäivät',
	'ALLOW_BIRTHDAYS_EXPLAIN'	=> 'Sallii syntymäajan syöttämisen ja iän näyttämisen profiilissa. Huomaa, että keskustelufoorumin etusivulla olevaa syntymäpäivälistaa hallitaan erikseen kuormituksen asetuksilla.',
	'ALLOW_BOOKMARKS'			=> 'Salli viestiketjujen lisääminen kirjanmerkkeihin',
	'ALLOW_BOOKMARKS_EXPLAIN'	=> 'Käyttäjä voi lisätä henkilökohtaisia kirjanmerkkejä.',
	'ALLOW_BBCODE'				=> 'Salli BBCode',
	'ALLOW_FORUM_NOTIFY'		=> 'Salli alueiden seuraaminen',
	'ALLOW_NAME_CHANGE'			=> 'Salli käyttäjätunnuksen vaihtaminen',
	'ALLOW_NO_CENSORS'			=> 'Salli sanasensuurin poistaminen käytöstä',
	'ALLOW_NO_CENSORS_EXPLAIN'	=> 'Käyttäjät voivat halutessaan poistaa viestien ja yksityisviestien automaattisen sanasensuurin käytöstä.',
	'ALLOW_PM_ATTACHMENTS'		=> 'Salli liitetiedostot yksityisviesteissä',
	'ALLOW_PM_REPORT'			=> 'Salli käyttäjien raportoida yksityisviestejä',
	'ALLOW_PM_REPORT_EXPLAIN'	=> 'Jos tämä asetus on käytössä, käyttäjät voivat raportoida vastaanottamansa tai lähettämänsä yksityisviestin keskustelufoorumin valvojille. Nämä yksityisviestit näkyvät tämän jälkeen valvojien hallintapaneelissa.',
	'ALLOW_QUICK_REPLY'			=> 'Salli pikavastaus',
	'ALLOW_QUICK_REPLY_EXPLAIN'	=> 'Tällä kytkimellä pikavastauksen voi poistaa käytöstä koko keskustelufoorumissa. Kun pikavastaus on käytössä, alueiden omat asetukset määrittävät, näytetäänkö pikavastaus yksittäisillä alueilla.',
	'ALLOW_QUICK_REPLY_BUTTON'	=> 'Lähetä ja ota pikavastaus käyttöön kaikilla alueilla',
	'ALLOW_SIG'					=> 'Salli allekirjoitukset',
	'ALLOW_SIG_BBCODE'			=> 'Salli BBCoden käyttö allekirjoituksissa',
	'ALLOW_SIG_FLASH'			=> 'Salli <code>[FLASH]</code>-BBCode-tagin käyttö allekirjoituksissa',
	'ALLOW_SIG_IMG'				=> 'Salli <code>[IMG]</code>-BBCode-tagin käyttö allekirjoituksissa',
	'ALLOW_SIG_LINKS'			=> 'Salli linkkien käyttö allekirjoituksissa',
	'ALLOW_SIG_LINKS_EXPLAIN'	=> 'Jos tätä ei sallita, <code>[URL]</code>-BBCode-tagi ja automaattiset URL-osoitteet ovat poissa käytöstä.',
	'ALLOW_SIG_SMILIES'			=> 'Salli hymiöiden käyttö allekirjoituksissa',
	'ALLOW_SMILIES'				=> 'Salli hymiöt',
	'ALLOW_TOPIC_NOTIFY'		=> 'Salli viestiketjujen seuraaminen',
	'BOARD_PM'					=> 'Yksityisviestit',
	'BOARD_PM_EXPLAIN'			=> 'Ota yksityisviestit käyttöön kaikille käyttäjille.',
	'ALLOW_BOARD_NOTIFICATIONS' => 'Salli keskustelufoorumin ilmoitukset',
));

// Avatar Settings
$lang = array_merge($lang, array(
	'ACP_AVATAR_SETTINGS_EXPLAIN'	=> 'Avatarit ovat yleensä pieniä, yksilöllisiä kuvia, jotka käyttäjä voi liittää itseensä. Tyylistä riippuen ne näytetään yleensä käyttäjätunnuksen alla viestiketjuja luettaessa. Täällä voit määrittää, miten käyttäjät voivat valita avatarinsa. Huomaa, että avatarien lähettämiseksi sinun on luotava jäljempänä annettu hakemisto ja varmistettava, että verkkopalvelin voi kirjoittaa siihen. Huomaa myös, että tiedostokoon rajoitukset koskevat vain lähetettyjä avatareja, eivät toiselta sivustolta linkitettyjä kuvia.',

	'ALLOW_AVATARS'					=> 'Ota avatarit käyttöön',
	'ALLOW_AVATARS_EXPLAIN'			=> 'Salli avatarien yleinen käyttö;<br>Jos poistat avatarit käytöstä kokonaan tai tietyntyyppiset avatarit, käytöstä poistettuja avatareja ei enää näytetä keskustelufoorumilla, mutta käyttäjät voivat edelleen ladata omat avatarinsa käyttäjän hallintapaneelissa.',
	'ALLOW_GRAVATAR'				=> 'Ota Gravatar-avatarit käyttöön',
	'ALLOW_LOCAL'					=> 'Ota avatar-galleria käyttöön',
	'ALLOW_REMOTE'					=> 'Ota linkitetyt avatarit käyttöön',
	'ALLOW_REMOTE_EXPLAIN'			=> 'Toiselta sivustolta linkitetyt avatarit<br><em><strong class="error">Varoitus:</strong> Jos otat tämän toiminnon käyttöön, käyttäjät saattavat pystyä tarkistamaan sellaisten tiedostojen ja palveluiden olemassaolon, jotka ovat käytettävissä vain lähiverkossa.</em>',
	'ALLOW_REMOTE_UPLOAD'			=> 'Ota avatarin haku linkistä käyttöön',
	'ALLOW_REMOTE_UPLOAD_EXPLAIN'	=> 'Salli avatarien hakeminen toiselta sivustolta.<br><em><strong class="error">Varoitus:</strong> Jos otat tämän toiminnon käyttöön, käyttäjät saattavat pystyä tarkistamaan sellaisten tiedostojen ja palveluiden olemassaolon, jotka ovat käytettävissä vain lähiverkossa.</em>',
	'ALLOW_UPLOAD'					=> 'Ota avatarien lähetys käyttöön',
	'AVATAR_GALLERY_PATH'			=> 'Avatar-gallerian polku',
	'AVATAR_GALLERY_PATH_EXPLAIN'	=> 'Esiasennettujen kuvien hakemistopolku phpBB:n juurihakemiston alla, esim. <samp>images/avatars/gallery</samp>.<br>Kaksi peräkkäistä pistettä, kuten <samp>../</samp>, poistetaan polusta tietoturvasyistä.',
	'AVATAR_STORAGE_PATH'			=> 'Avatarin tallennuspolku',
	'AVATAR_STORAGE_PATH_EXPLAIN'	=> 'Polku phpBB:n juurihakemiston alla, esim. <samp>images/avatars/upload</samp>.<br>Avatarien lähetys <strong>ei ole käytettävissä</strong>, jos tähän polkuun ei voi kirjoittaa.<br>Kaksi peräkkäistä pistettä, kuten <samp>../</samp>, poistetaan polusta tietoturvasyistä.',
	'MAX_AVATAR_SIZE'				=> 'Avatarin enimmäismitat',
	'MAX_AVATAR_SIZE_EXPLAIN'		=> 'Leveys x korkeus kuvapisteinä.',
	'MAX_FILESIZE'					=> 'Avatar-tiedoston enimmäiskoko',
	'MAX_FILESIZE_EXPLAIN'			=> 'Lähetettyjä avatartiedostoja varten. Nolla tarkoittaa rajoittamatonta kokoa tässä ohjelmassa, mutta palvelimen PHP-asetukset asettavat silti omat rajoituksensa tiedoston koolle.',
	'MIN_AVATAR_SIZE'				=> 'Avatarin vähimmäismitat',
	'MIN_AVATAR_SIZE_EXPLAIN'		=> 'Leveys x korkeus kuvapisteinä.',
));

// Message Settings
$lang = array_merge($lang, array(
	'ACP_MESSAGE_SETTINGS_EXPLAIN'		=> 'Täällä voit määritellä kaikki yksityisviestien oletusasetukset.',

	'ALLOW_BBCODE_PM'			=> 'Salli BBCoden käyttö yksityisviesteissä',
	'ALLOW_FLASH_PM'			=> 'Salli <code>[FLASH]</code>-BBCode-tagin käyttö',
	'ALLOW_FLASH_PM_EXPLAIN'	=> 'Huomaa, että mahdollisuus käyttää Flashia yksityisviesteissä riippuu myös oikeuksista, vaikka se olisi otettu käyttöön täällä.',
	'ALLOW_FORWARD_PM'			=> 'Salli yksityisviestin lähettäminen eteenpäin',
	'ALLOW_IMG_PM'				=> 'Salli <code>[IMG]</code>-BBCode-tagin käyttö',
	'ALLOW_MASS_PM'				=> 'Salli yksityisviestin lähettäminen usealle käyttäjälle ja ryhmälle',
	'ALLOW_MASS_PM_EXPLAIN'		=> 'Viestien lähetystä ryhmälle voi muuttaa ryhmän asetuksista.',
	'ALLOW_PRINT_PM'			=> 'Salli tulostusnäkymä yksityisviesteissä',
	'ALLOW_QUOTE_PM'			=> 'Salli viestin lainaaminen yksityisviesteissä',
	'ALLOW_SIG_PM'				=> 'Salli allekirjoitukset yksityisviesteissä',
	'ALLOW_SMILIES_PM'			=> 'Salli hymiöiden käyttäminen yksityisviesteissä',
	'BOXES_LIMIT'				=> 'Yksityisviestien enimmäismäärä laatikkoa kohden',
	'BOXES_LIMIT_EXPLAIN'		=> 'Käyttäjä voi vastaanottaa enintään tämän verran viestejä jokaiseen yksityisviestilaatikkoonsa. Aseta arvoksi 0, jos haluat sallia rajoittamattoman määrän viestejä.',
	'BOXES_MAX'					=> 'Yksityisviestikansioiden enimmäismäärä',
	'BOXES_MAX_EXPLAIN'			=> 'Oletuksena käyttäjä voi luoda tämän verran henkilökohtaisia kansioita yksityisviesteilleen.',
	'ENABLE_PM_ICONS'			=> 'Ota viestiketjujen kuvakkeet käyttöön yksityisviesteissä',
	'FULL_FOLDER_ACTION'		=> 'Täyden kansion oletustoiminto',
	'FULL_FOLDER_ACTION_EXPLAIN'=> 'Oletustoiminto, kun käyttäjän kansio on täynnä eikä käyttäjän omaa täyden kansion toimintoa voida käyttää. Ainoa poikkeus on ”Lähetetyt”-kansio, jossa oletustoiminto on aina vanhojen viestien poistaminen.',
	'HOLD_NEW_MESSAGES'			=> 'Pidätä uudet viestit',
	'PM_EDIT_TIME'				=> 'Rajoita muokkausaikaa',
	'PM_EDIT_TIME_EXPLAIN'		=> 'Rajoittaa aikaa, jonka kuluessa vielä toimittamatonta yksityisviestiä voi muokata. Arvo 0 poistaa rajoituksen käytöstä.',
	'PM_MAX_RECIPIENTS'			=> 'Vastaanottajien enimmäismäärä',
	'PM_MAX_RECIPIENTS_EXPLAIN'	=> 'Vastaanottajien enimmäismäärä yhdelle yksityisviestille. Nolla sallii rajattoman määrän. Tätä asetusta voi muokata ryhmäkohtaisesti ryhmien asetuksista.',
));

// Post Settings
$lang = array_merge($lang, array(
	'ACP_POST_SETTINGS_EXPLAIN'			=> 'Täällä voit muuttaa viestien lähetyksen oletusasetuksia.',
	'ALLOW_POST_LINKS'					=> 'Salli linkkien käyttö viesteissä ja yksityisviesteissä',
	'ALLOW_POST_LINKS_EXPLAIN'			=> 'Jos tätä ei sallita, <code>[URL]</code>-BBCode-tagi ja automaattiset URL-osoitteet ovat poissa käytöstä.',
	'ALLOWED_SCHEMES_LINKS'				=> 'Linkeissä sallitut protokollat',
	'ALLOWED_SCHEMES_LINKS_EXPLAIN'		=> 'Käyttäjät voivat lähettää vain URL-osoitteita, joissa ei ole protokollaa tai joissa on jokin tähän pilkuilla erotettuun luetteloon merkityistä protokollista.',
	'ALLOW_POST_FLASH'					=> 'Salli <code>[FLASH]</code>-BBCode-tagin käyttö viesteissä',
	'ALLOW_POST_FLASH_EXPLAIN'			=> 'Jos tätä ei sallita, <code>[FLASH]</code>-BBCode-tagi on poistettu käytöstä viesteissä. Muussa tapauksessa oikeusjärjestelmä määrittää, ketkä käyttäjät voivat käyttää <code>[FLASH]</code>-BBCode-tagia.',

	'BUMP_INTERVAL'					=> 'Tönäisyn aikaraja',
	'BUMP_INTERVAL_EXPLAIN'			=> 'Aikaraja minuutteina, tunteina tai päivinä viimeisestä viestistä, jonka jälkeen viestiketjun voi tönäistä. Nolla poistaa tönäisyt kokonaan käytöstä.',
	'CHAR_LIMIT'					=> 'Viestin merkkien enimmäismäärä',
	'CHAR_LIMIT_EXPLAIN'			=> 'Viestissä tai yksityisviestissä sallittujen merkkien määrä. Aseta nolla poistaaksesi rajoituksen käytöstä.',
	'DELETE_TIME'					=> 'Rajoita poistoaikaa',
	'DELETE_TIME_EXPLAIN'			=> 'Rajoittaa aikaa, jonka kuluessa uuden viestin voi poistaa. Arvo 0 poistaa rajoituksen käytöstä.',
	'DISPLAY_LAST_EDITED'			=> 'Näytä viimeisimmän muokkauksen tiedot',
	'DISPLAY_LAST_EDITED_EXPLAIN'	=> 'Valitse, näytetäänkö muokkaustiedot viestin yhteydessä.',
	'EDIT_TIME'						=> 'Rajoita muokkausaikaa',
	'EDIT_TIME_EXPLAIN'				=> 'Rajoittaa aikaa, jonka kuluessa uutta viestiä voi muokata. Arvo 0 poistaa rajoituksen käytöstä.',
	'FLOOD_INTERVAL'				=> 'Viestien lähetysväli',
	'FLOOD_INTERVAL_EXPLAIN'		=> 'Kuinka monta sekuntia käyttäjän on odotettava uusien viestien lähettämisen välillä. Jos haluat, että käyttäjät voivat ohittaa tämän rajan, muokkaa heidän oikeuksiaan.',
	'HOT_THRESHOLD'					=> 'Suositun viestiketjun raja',
	'HOT_THRESHOLD_EXPLAIN'			=> 'Viestien määrä viestiketjussa, jonka jälkeen viestiketju merkitään suosituksi. Aseta 0 poistaaksesi suositut viestiketjut käytöstä.',
	'MAX_POLL_OPTIONS'				=> 'Äänestyksen vaihtoehtojen enimmäismäärä',
	'MAX_POST_FONT_SIZE'			=> 'Viestissä olevan fontin enimmäiskoko',
	'MAX_POST_FONT_SIZE_EXPLAIN'	=> 'Viestissä sallittu fontin enimmäiskoko. Aseta nolla poistaaksesi rajoituksen käytöstä.',
	'MAX_POST_IMG_HEIGHT'			=> 'Viestissä olevan Flash-tiedoston enimmäiskorkeus',
	'MAX_POST_IMG_HEIGHT_EXPLAIN'	=> 'Viestissä olevan Flash-tiedoston enimmäiskorkeus. Aseta nolla poistaaksesi rajoituksen käytöstä.',
	'MAX_POST_IMG_WIDTH'			=> 'Viestissä olevan Flash-tiedoston enimmäisleveys',
	'MAX_POST_IMG_WIDTH_EXPLAIN'	=> 'Viestissä olevan Flash-tiedoston enimmäisleveys. Aseta nolla poistaaksesi rajoituksen käytöstä.',
	'MAX_POST_URLS'					=> 'Viestissä olevien linkkien enimmäismäärä',
	'MAX_POST_URLS_EXPLAIN'			=> 'Viestissä sallittujen linkkien enimmäismäärä. Aseta nolla poistaaksesi rajoituksen käytöstä.',
	'MIN_CHAR_LIMIT'				=> 'Viestin merkkien vähimmäismäärä',
	'MIN_CHAR_LIMIT_EXPLAIN'		=> 'Viestissä tai yksityisviestissä käyttäjältä vaadittava vähimmäismerkkimäärä. Pienin arvo tälle asetukselle on 1.',
	'POSTING'						=> 'Viestien lähetys',
	'POSTS_PER_PAGE'				=> 'Viestejä sivulla',
	'QUOTE_DEPTH_LIMIT'				=> 'Lainausten sisäkkäisyyden enimmäissyvyys',
	'QUOTE_DEPTH_LIMIT_EXPLAIN'		=> 'Viestissä sallittu lainausten sisäkkäisyyden enimmäissyvyys. Aseta nolla poistaaksesi rajoituksen käytöstä.',
	'SMILIES_LIMIT'					=> 'Viestissä olevien hymiöiden enimmäismäärä',
	'SMILIES_LIMIT_EXPLAIN'			=> 'Viestissä sallittujen hymiöiden enimmäismäärä. Aseta nolla poistaaksesi rajoituksen käytöstä.',
	'SMILIES_PER_PAGE'				=> 'Hymiöitä sivulla',
	'TOPICS_PER_PAGE'				=> 'Viestiketjuja sivulla',
));

// Signature Settings
$lang = array_merge($lang, array(
	'ACP_SIGNATURE_SETTINGS_EXPLAIN'	=> 'Täällä voit muuttaa allekirjoitusten oletusasetuksia.',

	'MAX_SIG_FONT_SIZE'				=> 'Allekirjoituksen fontin enimmäiskoko',
	'MAX_SIG_FONT_SIZE_EXPLAIN'		=> 'Allekirjoituksessa käytettävän fontin enimmäiskoko. Aseta nolla poistaaksesi rajoituksen käytöstä.',
	'MAX_SIG_IMG_HEIGHT'			=> 'Allekirjoituksen kuvan enimmäiskorkeus',
	'MAX_SIG_IMG_HEIGHT_EXPLAIN'	=> 'Allekirjoituksessa käytettävän kuva- tai Flash-tiedoston enimmäiskorkeus. Aseta nolla poistaaksesi rajoituksen käytöstä.',
	'MAX_SIG_IMG_WIDTH'				=> 'Allekirjoituksen kuvan enimmäisleveys',
	'MAX_SIG_IMG_WIDTH_EXPLAIN'		=> 'Allekirjoituksessa käytettävän kuva- tai Flash-tiedoston enimmäisleveys. Aseta nolla poistaaksesi rajoituksen käytöstä.',
	'MAX_SIG_LENGTH'				=> 'Allekirjoituksen enimmäispituus',
	'MAX_SIG_LENGTH_EXPLAIN'		=> 'Kuinka monta merkkiä käyttäjä voi kirjoittaa allekirjoitukseensa.',
	'MAX_SIG_SMILIES'				=> 'Hymiöiden enimmäismäärä allekirjoituksessa',
	'MAX_SIG_SMILIES_EXPLAIN'		=> 'Kuinka monta hymiötä käyttäjä voi lisätä allekirjoitukseensa. Aseta nolla poistaaksesi rajoituksen käytöstä.',
	'MAX_SIG_URLS'					=> 'Allekirjoituksen linkkien enimmäismäärä',
	'MAX_SIG_URLS_EXPLAIN'			=> 'Kuinka monta linkkiä käyttäjä voi lisätä allekirjoitukseensa. Aseta nolla poistaaksesi rajoituksen käytöstä.',
));

// Registration Settings
$lang = array_merge($lang, array(
	'ACP_REGISTER_SETTINGS_EXPLAIN'		=> 'Täällä voit määritellä rekisteröitymiseen ja profiiliin liittyviä asetuksia.',

	'ACC_ACTIVATION'				=> 'Tilien aktivointi',
	'ACC_ACTIVATION_EXPLAIN'		=> 'Tämä määrittää, pääsevätkö käyttäjät heti keskustelufoorumille vai vaaditaanko vahvistus. Voit myös poistaa uudet rekisteröitymiset kokonaan käytöstä. <em>Asetuksen ”Ota keskustelufoorumin sähköpostitoiminnot käyttöön” täytyy olla käytössä, jotta käyttäjän tai ylläpitäjän suorittamaa aktivointia voi käyttää.</em>',
	'ACC_ACTIVATION_WARNING'		=> 'Huomaa, että valittu aktivointitapa edellyttää sähköpostin olevan käytössä, muuten rekisteröityminen poistetaan käytöstä. Suosittelemme valitsemaan toisen aktivointitavan tai ottamaan sähköpostin uudelleen käyttöön.',
	'NEW_MEMBER_POST_LIMIT'			=> 'Uuden jäsenen viestiraja',
	'NEW_MEMBER_POST_LIMIT_EXPLAIN'	=> 'Uudet jäsenet kuuluvat <em>Uudet käyttäjät</em> -ryhmään, kunnes he ovat lähettäneet tämän verran viestejä. Ryhmän avulla voit estää heitä käyttämästä yksityisviestejä tai tarkistaa heidän viestinsä. <strong>Arvo 0 poistaa tämän ominaisuuden käytöstä.</strong>',
	'NEW_MEMBER_GROUP_DEFAULT'		=> 'Aseta Uudet käyttäjät -ryhmä oletukseksi',
	'NEW_MEMBER_GROUP_DEFAULT_EXPLAIN'	=> 'Jos asetus on käytössä ja uuden jäsenen viestiraja on määritetty, vasta rekisteröityneet käyttäjät lisätään <em>Uudet käyttäjät</em> -ryhmään, ja lisäksi tämä ryhmä asetetaan heidän oletusryhmäkseen. Tästä voi olla hyötyä, jos haluat määrittää ryhmälle oletuksena käytettävän arvonimen ja/tai avatarin, jonka käyttäjä sitten perii.',

	'ACC_ADMIN'					=> 'Ylläpitäjä',
	'ACC_DISABLE'				=> 'Poista rekisteröityminen käytöstä',
	'ACC_NONE'					=> 'Ei aktivointia (käyttäjä pääsee heti keskustelufoorumille)',
	'ACC_USER'					=> 'Käyttäjä (sähköpostivahvistus)',
//	'ACC_USER_ADMIN'			=> 'User + Admin',
	'ALLOW_EMAIL_REUSE'			=> 'Salli sähköpostiosoitteen uudelleenkäyttö',
	'ALLOW_EMAIL_REUSE_EXPLAIN'	=> 'Sallii eri käyttäjien rekisteröityä käyttämällä samaa sähköpostiosoitetta.',
	'COPPA'						=> 'COPPA',
	'COPPA_FAX'					=> 'COPPA-faksinumero',
	'COPPA_MAIL'				=> 'COPPA-postitusosoite',
	'COPPA_MAIL_EXPLAIN'		=> 'Vanhemmat lähettävät COPPA-rekisteröitymislomakkeen tähän osoitteeseen.',
	'ENABLE_COPPA'				=> 'Ota COPPA käyttöön',
	'ENABLE_COPPA_EXPLAIN'		=> 'Tämä vaatii käyttäjiä ilmoittamaan, ovatko he vähintään 13-vuotiaita, Yhdysvaltain COPPA-lain noudattamiseksi. Jos tämä on poissa käytöstä, COPPA-ryhmiä ei enää näytetä.',
	'MAX_CHARS'					=> 'Max',
	'MIN_CHARS'					=> 'Min',
	'NO_AUTH_PLUGIN'			=> 'Sopivaa tunnistautumisliitännäistä ei löytynyt.',
	'PASSWORD_LENGTH'			=> 'Salasanan pituus',
	'PASSWORD_LENGTH_EXPLAIN'	=> 'Salasanan merkkien vähimmäismäärä. Huomaa, että enimmäispituutta ei ole rajoitettu.',
	'REG_LIMIT'					=> 'Rekisteröitymisyritykset',
	'REG_LIMIT_EXPLAIN'			=> 'Kuinka monta kertaa käyttäjä voi yrittää ratkaista roskapostinestotehtävän, ennen kuin hänet lukitaan ulos istunnosta.',
	'USERNAME_ALPHA_ONLY'		=> 'Vain kirjaimet a–z ja numerot',
	'USERNAME_ALPHA_SPACERS'	=> 'Kirjaimet a–z, numerot, välilyönnit ja merkit -+_[]',
	'USERNAME_ASCII'			=> 'ASCII (ei kansainvälisiä Unicode-merkkejä)',
	'USERNAME_LETTER_NUM'		=> 'Mikä tahansa kirjain tai numero',
	'USERNAME_LETTER_NUM_SPACERS'	=> 'Mitkä tahansa kirjaimet, numerot, välilyönnit ja merkit -+_[]',
	'USERNAME_CHARS'			=> 'Käyttäjätunnuksissa sallitut merkit',
	'USERNAME_CHARS_ANY'		=> 'Mikä tahansa merkki',
	'USERNAME_CHARS_EXPLAIN'	=> 'Rajoita, millaisia merkkejä käyttäjä voi sisällyttää käyttäjätunnuksiinsa. Erotinmerkkejä ovat: välilyönti, -, +, _, [ ja ].',
	'USERNAME_LENGTH'			=> 'Käyttäjätunnuksen pituus',
	'USERNAME_LENGTH_EXPLAIN'	=> 'Käyttäjätunnuksessa olevien merkkien vähimmäis- ja enimmäismäärät.',
));

// Feeds
$lang = array_merge($lang, array(
	'ACP_FEED_MANAGEMENT'				=> 'Syötteiden asetukset',
	'ACP_FEED_MANAGEMENT_EXPLAIN'		=> 'Tämä moduuli tarjoaa useita ATOM-syötteitä ja jäsentää viestien BBCode-koodit, jotta ne ovat luettavissa ulkoisissa syötteissä.',

	'ACP_FEED_GENERAL'					=> 'Yleiset syötteiden asetukset',
	'ACP_FEED_POST_BASED'				=> 'Viestipohjaisten syötteiden asetukset',
	'ACP_FEED_TOPIC_BASED'				=> 'Viestiketjupohjaisten syötteiden asetukset',
	'ACP_FEED_SETTINGS_OTHER'			=> 'Muut syötteet ja asetukset',

	'ACP_FEED_ENABLE'					=> 'Ota syötteet käyttöön',
	'ACP_FEED_ENABLE_EXPLAIN'			=> 'Ottaa ATOM-syötteet käyttöön tai poistaa ne käytöstä koko keskustelufoorumissa.<br>Asetuksen poistaminen käytöstä poistaa kaikki syötteet käytöstä riippumatta alla olevista asetuksista.',
	'ACP_FEED_LIMIT'					=> 'Kohteiden lukumäärä',
	'ACP_FEED_LIMIT_EXPLAIN'			=> 'Näytettävien syötteen kohteiden enimmäismäärä.',

	'ACP_FEED_OVERALL'					=> 'Ota koko keskustelufoorumin syöte käyttöön',
	'ACP_FEED_OVERALL_EXPLAIN'			=> 'Kaikki keskustelufoorumin uudet viestit.',
	'ACP_FEED_FORUM'					=> 'Ota syötteet käyttöön aluekohtaisesti',
	'ACP_FEED_FORUM_EXPLAIN'			=> 'Yksittäisen alueen ja sen sisäalueiden uudet viestit.',
	'ACP_FEED_TOPIC'					=> 'Ota syötteet käyttöön viestiketjukohtaisesti',
	'ACP_FEED_TOPIC_EXPLAIN'			=> 'Yksittäisen viestiketjun uudet viestit.',

	'ACP_FEED_TOPICS_NEW'				=> 'Ota uusien viestiketjujen syöte käyttöön',
	'ACP_FEED_TOPICS_NEW_EXPLAIN'		=> 'Ottaa käyttöön ”Uudet viestiketjut” -syötteen, joka näyttää uusimmat viestiketjut ja niiden ensimmäisen viestin.',
	'ACP_FEED_TOPICS_ACTIVE'			=> 'Ota aktiivisten viestiketjujen syöte käyttöön',
	'ACP_FEED_TOPICS_ACTIVE_EXPLAIN'	=> 'Ottaa käyttöön ”Aktiiviset viestiketjut” -syötteen, joka näyttää viimeisimmät aktiiviset viestiketjut ja niihin tulleet uusimmat viestit.',
	'ACP_FEED_NEWS'						=> 'Uutissyöte',
	'ACP_FEED_NEWS_EXPLAIN'				=> 'Hae ensimmäinen viesti näiltä alueilta. Älä valitse yhtään aluetta poistaaksesi toiminnon käytöstä.<br>Voit valita useamman alueen pitämällä pohjassa <samp>CTRL</samp>-näppäintä ja napsauttamalla haluamiasi alueita.',

	'ACP_FEED_OVERALL_FORUMS'			=> 'Ota kaikkien alueiden syöte käyttöön',
	'ACP_FEED_OVERALL_FORUMS_EXPLAIN'	=> 'Ottaa käyttöön ”Kaikki alueet” -syötteen, joka näyttää listan alueista.',

	'ACP_FEED_HTTP_AUTH'				=> 'Salli HTTP-tunnistautuminen',
	'ACP_FEED_HTTP_AUTH_EXPLAIN'		=> 'Ottaa käyttöön HTTP-tunnistautumisen, jonka avulla käyttäjät voivat katsella vierailijoilta piilotettua sisältöä lisäämällä syötteen URL-osoitteeseen <samp>auth=http</samp>-parametrin. Huomaa, että jotkin PHP-kokoonpanot saattavat vaatia lisämuutoksia .htaccess-tiedostoon; ohjeet löytyvät kyseisestä tiedostosta. HTTP-tunnistautumista tuetaan vain salatuissa (https) yhteyksissä.',
	'ACP_FEED_ITEM_STATISTICS'			=> 'Kohteen tilastot',
	'ACP_FEED_ITEM_STATISTICS_EXPLAIN'	=> 'Näytä tilastoja syötteen kohteiden alla<br>(esim. kirjoittaja, päiväys ja aika, vastaukset, lukukerrat)',
	'ACP_FEED_EXCLUDE_ID'				=> 'Sulje pois nämä alueet',
	'ACP_FEED_EXCLUDE_ID_EXPLAIN'		=> 'Näiden alueiden sisältöä <strong>ei sisällytetä syötteisiin</strong>. Älä valitse yhtään aluetta hakeaksesi tiedot kaikilta alueilta.<br>Voit valita tai poistaa valinnan useammasta alueesta pitämällä pohjassa <samp>CTRL</samp>-näppäintä ja napsauttamalla haluamiasi alueita.',
));

// Visual Confirmation Settings
$lang = array_merge($lang, array(
	'ACP_VC_SETTINGS_EXPLAIN'				=> 'Täällä voit valita ja määrittää liitännäisiä, jotka on suunniteltu estämään roskapostibottien automaattinen lomakkeiden lähetys. Nämä liitännäiset toimivat yleensä esittämällä käyttäjälle <em>CAPTCHA</em>-tehtävän, jonka on tarkoitus olla tietokoneille vaikea ratkaista.',
	'ACP_VC_EXT_GET_MORE'					=> 'Lisää (ja mahdollisesti parempia) roskapostin torjuntaan tarkoitettuja liitännäisiä löydät täältä: <a href="https://www.phpbb.com/go/anti-spam-ext"><strong>phpBB.com Extensions Database</strong></a>. Lisätietoa roskapostin estämisestä keskustelufoorumillasi saat täältä: <a href="https://www.phpbb.com/go/anti-spam"><strong>phpBB.com Knowledge Base</strong></a>.',
	'AVAILABLE_CAPTCHAS'					=> 'Käytettävissä olevat liitännäiset',
	'CAPTCHA_UNAVAILABLE'					=> 'Tätä liitännäistä ei voi valita, koska sen vaatimukset eivät täyty.',
	'CAPTCHA_GD'							=> 'GD-kuva',
	'CAPTCHA_GD_3D'							=> 'Kolmiulotteinen GD-kuva',
	'CAPTCHA_GD_FOREGROUND_NOISE'			=> 'Etualan kohina',
	'CAPTCHA_GD_EXPLAIN'					=> 'Tekee GD:n avulla kehittyneemmän roskapostibotteja estävän kuvan.',
	'CAPTCHA_GD_FOREGROUND_NOISE_EXPLAIN'	=> 'Käytä etualan kohinaa tehdäksesi kuvasta vaikeammin luettavan.',
	'CAPTCHA_GD_X_GRID'						=> 'Taustakohina x-akselilla',
	'CAPTCHA_GD_X_GRID_EXPLAIN'				=> 'Käytä pienempää asetusta tehdäksesi kuvasta vaikeammin luettavan. 0 poistaa x-akselin taustakohinan.',
	'CAPTCHA_GD_Y_GRID'						=> 'Taustakohina y-akselilla',
	'CAPTCHA_GD_Y_GRID_EXPLAIN'				=> 'Käytä pienempää asetusta tehdäksesi kuvasta vaikeammin luettavan. 0 poistaa y-akselin taustakohinan.',
	'CAPTCHA_GD_WAVE'						=> 'Aaltovääristymä',
	'CAPTCHA_GD_WAVE_EXPLAIN'				=> 'Tämä luo aaltomaisen vääristymän kuvaan.',
	'CAPTCHA_GD_3D_NOISE'					=> 'Lisää 3D-kohinaobjekteja',
	'CAPTCHA_GD_3D_NOISE_EXPLAIN'			=> 'Tämä lisää objekteja kirjaimien päälle.',
	'CAPTCHA_GD_FONTS'						=> 'Käytä erilaisia fontteja',
	'CAPTCHA_GD_FONTS_EXPLAIN'				=> 'Tämä asetus määrittää, kuinka monta erilaista kirjainmuotoa käytetään. Voit käyttää oletusmuotoja tai lisätä muunneltuja kirjaimia. Voit myös lisätä pieniä kirjaimia.',
	'CAPTCHA_FONT_DEFAULT'					=> 'Oletus',
	'CAPTCHA_FONT_NEW'						=> 'Uudet muodot',
	'CAPTCHA_FONT_LOWER'					=> 'Käytä myös pieniä kirjaimia',
	'CAPTCHA_NO_GD'							=> 'Yksinkertainen kuva',
	'CAPTCHA_PREVIEW_MSG'					=> 'Muutoksiasi ei ole tallennettu. Tämä on vain esikatselu.',
	'CAPTCHA_PREVIEW_EXPLAIN'				=> 'Liitännäinen sellaisena kuin se näyttäisi nykyisellä valinnalla.',

	'CAPTCHA_SELECT'						=> 'Asennetut liitännäiset',
	'CAPTCHA_SELECT_EXPLAIN'				=> 'Alasvetovalikossa ovat keskustelufoorumin tunnistamat liitännäiset. Harmaana olevat vaihtoehdot eivät ole tällä hetkellä käytettävissä, ja ne saattavat vaatia asetusten määrittämistä ennen käyttöä.',
	'CAPTCHA_CONFIGURE'						=> 'Liitännäisen asetukset',
	'CAPTCHA_CONFIGURE_EXPLAIN'				=> 'Muuta valitsemasi liitännäisen asetuksia.',
	'CONFIGURE'								=> 'Määritä',
	'CAPTCHA_NO_OPTIONS'					=> 'Tällä liitännäisellä ei ole muokattavia asetuksia.',

	'VISUAL_CONFIRM_POST'					=> 'Ota roskapostibottien torjunta käyttöön vierailijoiden viesteissä',
	'VISUAL_CONFIRM_POST_EXPLAIN'			=> 'Vaatii vierailijoita suorittamaan roskapostinestotehtävän automaattisen viestien lähetyksen estämiseksi.',
	'VISUAL_CONFIRM_REG'					=> 'Ota roskapostibottien torjunta käyttöön rekisteröitymisessä',
	'VISUAL_CONFIRM_REG_EXPLAIN'			=> 'Vaatii uusia käyttäjiä suorittamaan roskapostinestotehtävän automaattisten rekisteröitymisten estämiseksi.',
	'VISUAL_CONFIRM_REFRESH'				=> 'Salli käyttäjien vaihtaa roskapostinestotehtävä',
	'VISUAL_CONFIRM_REFRESH_EXPLAIN'		=> 'Sallii rekisteröitymässä olevan käyttäjän pyytää uuden roskapostinestotehtävän, jos hän ei pysty ratkaisemaan nykyistä. Jotkin liitännäiset eivät välttämättä tue tätä asetusta.',
));

// Cookie Settings
$lang = array_merge($lang, array(
	'ACP_COOKIE_SETTINGS_EXPLAIN'		=> 'Nämä asetukset määrittävät, kuinka evästeet lähetetään käyttäjiesi selaimeen. Useimmissa tapauksissa oletusasetusten pitäisi olla riittävät. Jos joudut muuttamaan näitä, ole varovainen, sillä väärät asetukset voivat estää käyttäjiä kirjautumasta sisään. Jos käyttäjät eivät pysy kirjautuneina keskustelufoorumille, lue ohje <strong><a href="https://www.phpbb.com/support/go/cookie-settings">phpBB.com Knowledge Base – Virheellisten evästeasetusten korjaaminen</a></strong>.',

	'COOKIE_DOMAIN'					=> 'Evästeen verkkotunnus',
	'COOKIE_DOMAIN_EXPLAIN'			=> 'Useimmissa tapauksissa evästeen verkkotunnus on valinnainen. Jätä se tyhjäksi, jos olet epävarma.<br><br> Jos keskustelufoorumisi on integroitu muihin sovelluksiin tai sinulla on useita verkkotunnuksia, määritä evästeen verkkotunnus seuraavasti. Jos sinulla on esimerkiksi <i>example.com</i> ja <i>forums.example.com</i> tai <i>forums.example.com</i> ja <i>blog.example.com</i>, poista aliverkkotunnuksia, kunnes jäljellä on yhteinen verkkotunnus <i>example.com</i>. Lisää sitten piste yhteisen verkkotunnuksen eteen ja kirjoita .example.com (huomaa piste alussa).',
	'COOKIE_NAME'					=> 'Evästeen nimi',
	'COOKIE_NAME_EXPLAIN'			=> 'Tämä voi olla mitä tahansa, mutta tee siitä yksilöllinen. Siinä saa olla vain kirjaimia a–z, numeroita, alaviivoja ja yhdysmerkkejä. Kun evästeiden asetuksia muutetaan, evästeen nimeä tulisi myös vaihtaa.',
	'COOKIE_NAME_INVALID'			=> 'Evästeen nimessä saa olla vain kirjaimia a–z, numeroita, alaviivoja ja yhdysmerkkejä.',
	'COOKIE_NOTICE'					=> 'Evästehuomautus',
	'COOKIE_NOTICE_EXPLAIN'			=> 'Jos tämä on käytössä, keskustelufoorumilla vieraileville käyttäjille näytetään huomautus evästeiden käyttämisestä. Keskustelufoorumisi sisällöstä ja käytössä olevista laajennuksista riippuen tämä saattaa olla lain vaatima.',
	'COOKIE_PATH'					=> 'Evästeen polku',
	'COOKIE_PATH_EXPLAIN'			=> 'Tämä on yleensä sama kuin skriptin polku tai pelkkä kauttaviiva, jolloin eväste on käytettävissä koko verkkotunnuksessa.',
	'COOKIE_SECURE'					=> 'Suojattu eväste',
	'COOKIE_SECURE_EXPLAIN'			=> 'Jos palvelimesi käyttää SSL:ää, ota tämä käyttöön. Muussa tapauksessa jätä tämä pois käytöstä. Jos tämä on käytössä eikä palvelin käytä SSL:ää, uudelleenohjauksissa tapahtuu palvelinvirheitä.',
	'ONLINE_LENGTH'					=> 'Paikallaolijoiden listan aikaväli',
	'ONLINE_LENGTH_EXPLAIN'			=> 'Kuinka monen minuutin toimettomuuden jälkeen käyttäjä poistuu paikallaolijoiden listasta. Mitä suurempi arvo, sitä enemmän listan muodostaminen kuormittaa palvelinta.',
	'SESSION_LENGTH'				=> 'Istunnon pituus',
	'SESSION_LENGTH_EXPLAIN'		=> 'Istunto vanhenee tämän ajan jälkeen (sekunteina).',
	'SESSION_GC'					=> 'Istuntojen siivousväli',
	'SESSION_GC_EXPLAIN'			=> 'Istunnot siivotaan tämän ajan jälkeen (sekunteina).',
	'SESSION_GUEST_LENGTH'			=> 'Vierailijan istunnon pituus',
	'SESSION_GUEST_LENGTH_EXPLAIN'	=> 'Vierailijan istunto vanhenee tämän ajan jälkeen (sekunteina).',
	'SESSION_GUEST_GC'				=> 'Vierailijoiden istuntojen siivousväli',
	'SESSION_GUEST_GC_EXPLAIN'		=> 'Vierailijoiden istunnot siivotaan tämän ajan jälkeen (sekunteina).',
));

// Contact Settings
$lang = array_merge($lang, array(
	'ACP_CONTACT_SETTINGS_EXPLAIN'		=> 'Täällä voit ottaa yhteydenottosivun käyttöön tai poistaa sen käytöstä sekä lisätä sivulla näytettävän tekstin.',

	'CONTACT_US_ENABLE'				=> 'Ota yhteydenottosivu käyttöön',
	'CONTACT_US_ENABLE_EXPLAIN'		=> 'Tämän sivun avulla käyttäjät voivat lähettää sähköpostia keskustelufoorumin ylläpitäjille. Huomaa, että myös koko keskustelufoorumin sähköpostitoimintojen on oltava käytössä. Löydät tämän asetuksen kohdasta Yleinen &gt; Asiakasohjelmien viestintä &gt; Sähköpostiasetukset.',

	'CONTACT_US_INFO'				=> 'Yhteystiedot',
	'CONTACT_US_INFO_EXPLAIN'		=> 'Tämä viesti näkyy yhteydenottosivulla',
	'CONTACT_US_INFO_PREVIEW'		=> 'Yhteydenottosivun tiedot – esikatselu',
	'CONTACT_US_INFO_UPDATED'		=> 'Yhteydenottosivun tiedot on päivitetty.',
));

// Load Settings
$lang = array_merge($lang, array(
	'ACP_LOAD_SETTINGS_EXPLAIN'	=> 'Täällä voit ottaa käyttöön tai poistaa käytöstä tiettyjä keskustelufoorumin toimintoja vähentääksesi palvelimen kuormitusta. Useimmilla palvelimilla toimintoja ei tarvitse poistaa käytöstä. Joissakin järjestelmissä tai jaetuissa palvelinympäristöissä voi kuitenkin olla hyödyllistä poistaa käytöstä toiminnot, joita et todella tarvitse. Voit myös määrittää järjestelmän kuormalle ja aktiivisille istunnoille rajat, joiden ylittyessä keskustelufoorumi siirtyy pois käytöstä.',

	'ALLOW_CDN'						=> 'Salli kolmannen osapuolen sisällönjakeluverkkojen käyttö',
	'ALLOW_CDN_EXPLAIN'				=> 'Jos tämä asetus on käytössä, jotkin tiedostot toimitetaan ulkopuolisilta kolmannen osapuolen palvelimilta oman palvelimesi sijaan. Tämä vähentää palvelimesi käyttämää verkon kaistanleveyttä, mutta voi aiheuttaa yksityisyysongelman joissakin maissa. Oletusarvoisessa phpBB-asennuksessa tähän kuuluu ”jQuery”-kirjaston ja ”Open Sans” -fontin lataaminen Googlen sisällönjakeluverkosta. Sama koskee ”Font Awesome” -fonttia, jota phpBB ja jotkin laajennukset käyttävät kuvakkeiden piirtämiseen.',
	'ALLOW_LIVE_SEARCHES'			=> 'Salli reaaliaikaiset haut',
	'ALLOW_LIVE_SEARCHES_EXPLAIN'	=> 'Jos tämä asetus on käytössä, käyttäjille ehdotetaan avainsanoja, kun he kirjoittavat tiettyihin kenttiin keskustelufoorumilla.',
	'CUSTOM_PROFILE_FIELDS'			=> 'Mukautetut profiilikentät',
	'LIMIT_LOAD'					=> 'Rajoita järjestelmän kuormaa',
	'LIMIT_LOAD_EXPLAIN'			=> 'Jos järjestelmän 1 minuutin keskikuorma ylittää tämän arvon, keskustelufoorumi siirtyy automaattisesti pois käytöstä. Arvo 1.0 vastaa noin 100 %:n käyttöastetta yhdellä prosessorilla. Tämä toimii vain UNIX-pohjaisilla palvelimilla ja vain silloin, kun tieto on saatavilla. Arvo nollautuu itsestään arvoon 0, jos phpBB ei pystynyt hakemaan kuormarajaa.',
	'LIMIT_SESSIONS'				=> 'Rajoita istuntoja',
	'LIMIT_SESSIONS_EXPLAIN'		=> 'Jos istuntojen määrä ylittää tämän arvon yhden minuutin aikana, keskustelufoorumi siirtyy pois käytöstä. Aseta 0, jos istuntojen määrää ei rajoiteta.',
	'LOAD_CPF_MEMBERLIST'			=> 'Salli tyylien näyttää mukautetut profiilikentät jäsenlistassa',
	'LOAD_CPF_PM'					=> 'Näytä mukautetut profiilikentät yksityisviesteissä',
	'LOAD_CPF_VIEWPROFILE'			=> 'Näytä mukautetut profiilikentät käyttäjien profiileissa',
	'LOAD_CPF_VIEWTOPIC'			=> 'Näytä mukautetut profiilikentät viestiketjun sivuilla',
	'LOAD_USER_ACTIVITY'			=> 'Näytä käyttäjän aktiivisuus',
	'LOAD_USER_ACTIVITY_EXPLAIN'	=> 'Näyttää aktiivisen viestiketjun/alueen käyttäjien profiileissa ja käyttäjän hallintapaneelissa. Tämän poistamista käytöstä suositellaan keskustelufoorumeilla, joilla on yli miljoona viestiä.',
	'LOAD_USER_ACTIVITY_LIMIT'		=> 'Käyttäjän aktiivisuuden viestiraja',
	'LOAD_USER_ACTIVITY_LIMIT_EXPLAIN'	=> 'Aktiivista viestiketjua/aluetta ei näytetä käyttäjille, joilla on enemmän kuin tässä määritelty määrä viestejä. Aseta arvoksi 0 poistaaksesi rajoituksen käytöstä.',
	'READ_NOTIFICATION_EXPIRE_DAYS'	=> 'Luettujen ilmoitusten vanheneminen',
	'READ_NOTIFICATION_EXPIRE_DAYS_EXPLAIN' => 'Kuinka monen päivän kuluttua luettu ilmoitus poistetaan automaattisesti. Arvolla 0 ilmoitukset säilyvät pysyvästi.',
	'RECOMPILE_STYLES'				=> 'Käännä vanhentuneet tyylikomponentit uudelleen',
	'RECOMPILE_STYLES_EXPLAIN'		=> 'Tarkistaa tiedostojärjestelmästä päivitetyt tyylikomponentit ja kääntää ne uudelleen.',
	'YES_ACCURATE_PM_BUTTON'			=> 'Ota käyttöön oikeuksista riippuva yksityisviestipainike viestiketjujen sivuilla',
	'YES_ACCURATE_PM_BUTTON_EXPLAIN'	=> 'Jos tämä asetus on käytössä, yksityisviestipainike näytetään viestien yhteydessä vain niiden käyttäjien profiilitiedoissa, joilla on oikeus lukea yksityisviestejä.',
	'YES_ANON_READ_MARKING'			=> 'Ota viestiketjujen merkitseminen käyttöön vierailijoille',
	'YES_ANON_READ_MARKING_EXPLAIN'	=> 'Tallentaa vierailijoiden luettu/lukematon-tilatiedot. Jos tämä on poistettu käytöstä, viestit merkitään vierailijoille aina luetuiksi.',
	'YES_BIRTHDAYS'					=> 'Ota syntymäpäivälista käyttöön',
	'YES_BIRTHDAYS_EXPLAIN'			=> 'Jos tämä on poistettu käytöstä, syntymäpäivälistaa ei enää näytetä. Jotta tämä asetus tulisi voimaan, myös syntymäpäiväominaisuuden on oltava käytössä.',
	'YES_JUMPBOX'					=> 'Ota hyppyvalikon näyttäminen käyttöön',
	'YES_MODERATORS'				=> 'Ota valvojien näyttäminen käyttöön',
	'YES_ONLINE'					=> 'Ota paikalla olevien käyttäjien lista käyttöön',
	'YES_ONLINE_EXPLAIN'			=> 'Näytä paikalla olevien käyttäjien tiedot etusivulla sekä alueiden ja viestiketjujen sivuilla.',
	'YES_ONLINE_GUESTS'				=> 'Ota paikalla olevien vierailijoiden lista käyttöön Paikallaolijat-sivulla',
	'YES_ONLINE_GUESTS_EXPLAIN'		=> 'Salli vierailijoiden tietojen näyttäminen Paikallaolijat-sivulla.',
	'YES_ONLINE_TRACK'				=> 'Ota käyttäjän paikalla/poissa-tilatiedon näyttäminen käyttöön',
	'YES_ONLINE_TRACK_EXPLAIN'		=> 'Näyttää käyttäjän paikallaolotiedon profiileissa ja viestiketjujen sivuilla.',
	'YES_POST_MARKING'				=> 'Ota pisteelliset viestiketjut käyttöön',
	'YES_POST_MARKING_EXPLAIN'		=> 'Ilmaisee, onko käyttäjä lähettänyt viestin viestiketjuun.',
	'YES_READ_MARKING'				=> 'Ota viestiketjujen palvelinpuolinen merkitseminen käyttöön',
	'YES_READ_MARKING_EXPLAIN'		=> 'Tallentaa luettu/lukematon-tilatiedot tietokantaan evästeen sijaan.',
	'YES_UNREAD_SEARCH'				=> 'Ota lukemattomien viestien haku käyttöön',
));

// Auth settings
$lang = array_merge($lang, array(
	'ACP_AUTH_SETTINGS_EXPLAIN'	=> 'phpBB tukee tunnistautumisliitännäisiä eli moduuleita. Niiden avulla voit määrittää, miten käyttäjät tunnistetaan kirjautuessaan sisään keskustelufoorumille. phpBB:n mukana toimitetaan oletuksena neljä liitännäistä: DB, LDAP, Apache ja OAuth. Kaikki menetelmät eivät vaadi lisätietoja, joten täytä vain ne kentät, jotka koskevat valittua menetelmää.',

	'AUTH_METHOD'				=> 'Valitse tunnistautumismenetelmä',

	'AUTH_PROVIDER_OAUTH_ERROR_ELEMENT_MISSING'	=> 'Jokaiselle käytössä olevalle OAuth-palveluntarjoajalle täytyy antaa sekä avain että salaisuus. Yhdelle OAuth-palveluntarjoajalle on annettu vain toinen.',
	'AUTH_PROVIDER_OAUTH_EXPLAIN'				=> 'Jokainen OAuth-palvelu vaatii yksilöllisen salaisuuden ja avaimen tunnistautuakseen ulkoiseen palvelimeen. OAuth-palvelun pitäisi toimittaa ne, kun rekisteröit sivustosi sen käyttöön, ja ne tulee syöttää täsmälleen siinä muodossa kuin ne sinulle annettiin.<br>Palvelua, jolle ei ole syötetty sekä avainta että salaisuutta, ei ole keskustelufoorumin käyttäjien käytettävissä. Huomaa myös, että käyttäjät voivat edelleen rekisteröityä ja kirjautua sisään DB-tunnistautumisliitännäisellä.',
	'AUTH_PROVIDER_OAUTH_KEY'					=> 'Avain',
	'AUTH_PROVIDER_OAUTH_TITLE'					=> 'OAuth',
	'AUTH_PROVIDER_OAUTH_SECRET'				=> 'Salaisuus',

	'APACHE_SETUP_BEFORE_USE'	=> 'Verkkopalvelimen tunnistautuminen on määritettävä, ennen kuin vaihdat phpBB:n käyttämään tätä menetelmää. Verkkopalvelimen on välitettävä tunnistautuneen käyttäjän käyttäjätunnus REMOTE_USER-muuttujassa, ja sen on suojattava koko keskustelufoorumi. Huomaa, että verkkopalvelimen tunnistautumisessa käyttämäsi käyttäjätunnuksen on oltava sama kuin phpBB-käyttäjätunnuksesi.',

	'LDAP'							=> 'LDAP',
	'LDAP_DN'						=> 'LDAP base <var>dn</var>',
	'LDAP_DN_EXPLAIN'				=> 'Tämä on DN-nimi (Distinguished Name), joka määrittää käyttäjätietojen sijainnin, esim. <samp>o=My Company,c=US</samp>.',
	'LDAP_EMAIL'					=> 'LDAP-sähköpostiattribuutti',
	'LDAP_EMAIL_EXPLAIN'			=> 'Aseta tähän käyttäjämerkinnän sähköpostiattribuutin nimi (jos sellainen on), niin uusien käyttäjien sähköpostiosoite asetetaan automaattisesti. Jos tämä jätetään tyhjäksi, ensimmäistä kertaa kirjautuvien käyttäjien sähköpostiosoite jää tyhjäksi.',
	'LDAP_INCORRECT_USER_PASSWORD'	=> 'Sidonta LDAP-palvelimeen epäonnistui annetulla käyttäjätunnuksella ja salasanalla.',
	'LDAP_NO_EMAIL'					=> 'Määritettyä sähköpostiattribuuttia ei ole olemassa.',
	'LDAP_NO_IDENTITY'				=> 'Kirjautumisidentiteettiä ei löytynyt käyttäjälle %s.',
	'LDAP_PASSWORD'					=> 'LDAP-salasana',
	'LDAP_PASSWORD_EXPLAIN'			=> 'Jätä tyhjäksi käyttääksesi anonyymiä sidontaa, muussa tapauksessa anna yllä olevan käyttäjän salasana. Pakollinen Active Directory -palvelimille.<br><em><strong>Varoitus:</strong> Tämä salasana tallennetaan tietokantaan tavallisena tekstinä, ja sen näkevät kaikki, joilla on pääsy tietokantaasi tai jotka voivat katsoa tätä asetussivua.</em>',
	'LDAP_PORT'						=> 'LDAP-palvelimen portti',
	'LDAP_PORT_EXPLAIN'				=> 'Halutessasi voit määrittää portin, jota käytetään LDAP-palvelimeen yhdistämiseen oletusportin 389 sijaan.',
	'LDAP_SERVER'					=> 'LDAP-palvelimen nimi',
	'LDAP_SERVER_EXPLAIN'			=> 'Jos LDAP-tunnistautuminen on käytössä, tämä on LDAP-palvelimen isäntänimi tai IP-osoite. Vaihtoehtoisesti voit määrittää osoitteen muodossa ldap://hostname:port/',
	'LDAP_UID'						=> 'LDAP-<var>uid</var>',
	'LDAP_UID_EXPLAIN'				=> 'Tällä avaimella etsitään annettua kirjautumisidentiteettiä, esim. <var>uid</var>, <var>sn</var> jne.',
	'LDAP_USER'						=> 'LDAP-käyttäjän <var>dn</var>',
	'LDAP_USER_EXPLAIN'				=> 'Jätä tyhjäksi käyttääksesi anonyymiä sidontaa. Jos tämä on täytetty, phpBB käyttää annettua DN-nimeä (Distinguished Name) kirjautumisyrityksissä oikean käyttäjän löytämiseen, esim. <samp>uid=Username,ou=MyUnit,o=MyCompany,c=US</samp>. Pakollinen Active Directory -palvelimille.',
	'LDAP_USER_FILTER'				=> 'LDAP-käyttäjän suodatus',
	'LDAP_USER_FILTER_EXPLAIN'		=> 'Halutessasi voit rajoittaa etsittyjä objekteja lisäsuodattimilla. Esimerkiksi <samp>objectClass=posixGroup</samp> asettaa käyttöön <samp>(&amp;(uid=$username)(objectClass=posixGroup))</samp>',
));

// Server Settings
$lang = array_merge($lang, array(
	'ACP_SERVER_SETTINGS_EXPLAIN'	=> 'Täällä voit määritellä palvelin- ja verkkotunnusriippuvaiset asetukset. Pidä huoli, että antamasi tieto on oikein. Virheet tässä aiheuttavat sähköpostiin virheellisiä tietoja. Verkkotunnuksen nimeä antaessasi muista, että siihen kuuluu myös http:// tai jokin muu käytössäsi oleva protokolla. Muuta portin arvoa vain, jos tiedät palvelimen käyttävän toista porttia. Portti 80 on yleensä oikea.',

	'ENABLE_GZIP'				=> 'Ota GZip-pakkaus käyttöön',
	'ENABLE_GZIP_EXPLAIN'		=> 'Luotu sisältö pakataan ennen sen lähettämistä käyttäjälle. Tämä voi vähentää verkkoliikennettä, mutta kuormittaa myös suoritinta sekä palvelimella että käyttäjän päässä. Vaatii, että PHP:n zlib-laajennus on ladattu.',
	'FORCE_SERVER_VARS'			=> 'Pakota URL-asetukset',
	'FORCE_SERVER_VARS_EXPLAIN'	=> 'Jos asetus on käytössä, tässä määritetyt palvelinasetukset korvaavat automaattisesti tunnistetut arvot.',
	'ICONS_PATH'				=> 'Viestien kuvakkeiden tallennuspolku',
	'ICONS_PATH_EXPLAIN'		=> 'Polku phpBB:n juurihakemiston alla, esim. <samp>images/icons</samp>.',
	'MOD_REWRITE_ENABLE'		=> 'Ota URL-uudelleenkirjoitus käyttöön',
	'MOD_REWRITE_ENABLE_EXPLAIN' => 'Kun tämä on käytössä, ’app.php’ sisältävät URL-osoitteet kirjoitetaan uudelleen niin, että tiedostonimi poistuu (esim. app.php/foo muuttuu muotoon /foo). <strong>Toiminto vaatii Apache-palvelimen mod_rewrite-moduulin; jos tämä asetus on käytössä ilman mod_rewrite-tukea, keskustelufoorumisi URL-osoitteet voivat lakata toimimasta.</strong>',
	'MOD_REWRITE_DISABLED'		=> '<strong>mod_rewrite</strong>-moduuli on poistettu käytöstä Apache-verkkopalvelimellasi. Ota moduuli käyttöön tai ota yhteyttä verkkopalveluntarjoajaasi, jos haluat ottaa tämän ominaisuuden käyttöön.',
	'MOD_REWRITE_INFORMATION_UNAVAILABLE' => 'Sitä, tukeeko tämä palvelin URL-osoitteiden uudelleenkirjoitusta, ei voitu selvittää. Tämän asetuksen voi ottaa käyttöön, mutta jos URL-osoitteiden uudelleenkirjoitus ei ole käytettävissä, tämän keskustelufoorumin tuottamat polut (esimerkiksi linkeissä käytettävät) saattavat olla rikki. Ota yhteyttä verkkopalveluntarjoajaasi, jos et ole varma, voitko ottaa tämän ominaisuuden turvallisesti käyttöön.',
	'PATH_SETTINGS'				=> 'Polun asetukset',
	'RANKS_PATH'				=> 'Arvonimen kuvakkeen tallennuspolku',
	'RANKS_PATH_EXPLAIN'		=> 'Polku phpBB:n juurihakemiston alla, esim. <samp>images/ranks</samp>.',
	'SCRIPT_PATH'				=> 'Skriptin polku',
	'SCRIPT_PATH_EXPLAIN'		=> 'Polku, jossa phpBB sijaitsee suhteessa verkkotunnukseen, esimerkiksi <samp>/phpBB3</samp>.',
	'SERVER_NAME'				=> 'Verkkotunnus',
	'SERVER_NAME_EXPLAIN'		=> 'Tämän keskustelufoorumin verkkotunnus (esimerkiksi: <samp>example.com</samp>).',
	'SERVER_PORT'				=> 'Palvelimen portti',
	'SERVER_PORT_EXPLAIN'		=> 'Palvelimen käyttämä portti (esim. ”443”, kun käytössä on <em>https</em>, tai ”80”, kun käytössä on <em>http</em>). Vaihda tätä vain, jos se ei ole oikein.',
	'SERVER_PROTOCOL'			=> 'Palvelimen protokolla',
	'SERVER_PROTOCOL_EXPLAIN'	=> 'Tätä protokollaa käytetään, jos asetus on pakotettu. Jos tämä on tyhjä tai protokollaa ei ole pakotettu, tämä määritellään suojatun evästeen asetuksilla (<samp>http://</samp> tai <samp>https://</samp>).',
	'SERVER_URL_SETTINGS'		=> 'Palvelimen URL-asetukset',
	'SMILIES_PATH'				=> 'Hymiöiden tallennuspolku',
	'SMILIES_PATH_EXPLAIN'		=> 'Polku phpBB:n juurihakemiston alla, esim. <samp>images/smilies</samp>.',
	'UPLOAD_ICONS_PATH'			=> 'Tunnisteryhmien kuvakkeiden tallennuspolku',
	'UPLOAD_ICONS_PATH_EXPLAIN'	=> 'Polku phpBB:n juurihakemiston alla, esim. <samp>images/upload_icons</samp>.',
	'USE_SYSTEM_CRON'			=> 'Suorita jaksoitetut tehtävät käyttöjärjestelmän cronilla',
	'USE_SYSTEM_CRON_EXPLAIN'	=> 'Kun asetus on poissa käytöstä, phpBB huolehtii jaksoitettujen tehtävien suorittamisesta automaattisesti. Kun asetus on käytössä, phpBB ei ajasta jaksoitettuja tehtäviä itse, vaan järjestelmän ylläpitäjän on huolehdittava siitä, että käyttöjärjestelmän cron suorittaa komennon <code>bin/phpbbcli.php cron:run</code> säännöllisin väliajoin (esim. 5 minuutin välein).',
));

// Security Settings
$lang = array_merge($lang, array(
	'ACP_SECURITY_SETTINGS_EXPLAIN'		=> 'Täällä voit määritellä kirjautumiseen ja istuntoon liittyviä asetuksia.',

	'ALL'							=> 'Kaikki',
	'ALLOW_AUTOLOGIN'				=> 'Salli ”Muista minut” -kirjautumiset',
	'ALLOW_AUTOLOGIN_EXPLAIN'		=> 'Määrittää, tarjotaanko käyttäjille ”Muista minut” -valintaa heidän saapuessaan keskustelufoorumille.',
	'ALLOW_PASSWORD_RESET'			=> 'Salli salasanan nollaus (”Unohdin salasanani”)',
	'ALLOW_PASSWORD_RESET_EXPLAIN'	=> 'Määrittää, voivatko käyttäjät käyttää kirjautumissivun ”Unohdin salasanani” -linkkiä tilinsä palauttamiseen. Jos käytät ulkoista tunnistautumista, voit haluta poistaa tämän toiminnon käytöstä.',
	'AUTOLOGIN_LENGTH'				=> '”Muista minut” -kirjautumisavaimen voimassaoloaika (päivinä)',
	'AUTOLOGIN_LENGTH_EXPLAIN'		=> 'Päivien määrä, jonka jälkeen ”Muista minut” -kirjautumisavaimet poistetaan. Aseta nolla poistaaksesi toiminnon käytöstä.',
	'BROWSER_VALID'					=> 'Varmenna selain',
	'BROWSER_VALID_EXPLAIN'			=> 'Ottaa selaimen varmennuksen käyttöön jokaiselle istunnolle parantaen näin tietoturvaa.',
	'CHECK_DNSBL'					=> 'Tarkista IP-osoite käyttämällä DNS blackhole -listaa',
	'CHECK_DNSBL_EXPLAIN'			=> 'Jos tämä on käytössä, IP-osoite tarkistetaan käyttämällä seuraavia DNSBL-palveluita aina rekisteröitymisen ja viestin kirjoittamisen yhteydessä: <a href="http://spamcop.net">spamcop.net</a> ja <a href="http://www.spamhaus.org">www.spamhaus.org</a>. Tämä tarkistus saattaa kestää palvelimen asetuksista riippuen hetken aikaa. Jos tässä tarkistuksessa kestää jatkuvasti liian kauan tai se antaa virheellisiä tuloksia, kannattaa poistaa tämä tarkistus käytöstä.',
	'CLASS_B'						=> 'A.B',
	'CLASS_C'						=> 'A.B.C',
	'EMAIL_CHECK_MX'				=> 'Tarkista, onko sähköpostin verkkotunnuksella kelvollinen MX-tietue',
	'EMAIL_CHECK_MX_EXPLAIN'		=> 'Jos tämä on käytössä, rekisteröitymisen ja profiilin muutosten yhteydessä annetun sähköpostiosoitteen verkkotunnuksesta tarkistetaan, onko sillä kelvollinen MX-tietue.',
	'FORCE_PASS_CHANGE'				=> 'Pakota salasanan muuttaminen',
	'FORCE_PASS_CHANGE_EXPLAIN'		=> 'Pakottaa käyttäjän vaihtamaan salasanansa, kun asetettu määrä päiviä on kulunut. Aseta nolla poistaaksesi toiminnon käytöstä.',
	'FORM_TIME_MAX'					=> 'Enimmäisaika lomakkeen lähettämiseen',
	'FORM_TIME_MAX_EXPLAIN'			=> 'Aikaraja, jonka sisällä käyttäjän on lähetettävä lomake. Aseta -1 poistaaksesi toiminnon käytöstä. Huomaa, että lomake voi lakata kelpaamasta, jos istunto vanhenee tästä asetuksesta huolimatta.',
	'FORM_SID_GUESTS'				=> 'Sido lomake vierailijan istuntoon',
	'FORM_SID_GUESTS_EXPLAIN'		=> 'Jos tämä on käytössä, vierailijoille annettu lomaketunniste on istuntokohtainen. Tämä voi aiheuttaa ongelmia joidenkin internetpalveluntarjoajien kanssa.',
	'FORWARDED_FOR_VALID'			=> 'Varmenna <var>X_FORWARDED_FOR</var>-otsake',
	'FORWARDED_FOR_VALID_EXPLAIN'	=> 'Istuntoa jatketaan vain, jos lähetetty <var>X_FORWARDED_FOR</var>-otsake on sama kuin edellisen pyynnön mukana lähetetty. Myös porttikiellot tarkistetaan <var>X_FORWARDED_FOR</var>-otsakkeen IP-osoitteista.',
	'IP_VALID'						=> 'Istunnon IP-osoitteen varmennus',
	'IP_VALID_EXPLAIN'				=> 'Määrittää, mitä osaa käyttäjän IP-osoitteesta käytetään istunnon varmentamiseen: <samp>Kaikki</samp> vertaa koko osoitetta, <samp>A.B.C</samp> ensimmäisiä x.x.x, <samp>A.B</samp> ensimmäisiä x.x ja <samp>Ei mitään</samp> poistaa tarkistuksen käytöstä. IPv6-osoitteista <samp>A.B.C</samp> vertaa ensimmäisiä 4 ryhmää ja <samp>A.B</samp> ensimmäisiä 3 ryhmää.',
	'IP_LOGIN_LIMIT_MAX'			=> 'Kirjautumisyritysten enimmäismäärä IP-osoitetta kohden',
	'IP_LOGIN_LIMIT_MAX_EXPLAIN'	=> 'Kuinka monta kirjautumisyritystä yhdestä IP-osoitteesta sallitaan, ennen kuin roskapostinestotehtävä vaaditaan. Arvolla 0 tehtävää ei vaadita IP-osoitteen perusteella.',
	'IP_LOGIN_LIMIT_TIME'			=> 'IP-osoitteen kirjautumisyritysten vanhenemisaika',
	'IP_LOGIN_LIMIT_TIME_EXPLAIN'	=> 'Kirjautumisyritykset mitätöityvät tämän ajan jälkeen.',
	'IP_LOGIN_LIMIT_USE_FORWARDED'	=> 'Rajoita kirjautumisyrityksiä <var>X_FORWARDED_FOR</var>-otsakkeella',
	'IP_LOGIN_LIMIT_USE_FORWARDED_EXPLAIN'	=> 'Rajoittaa kirjautumisyrityksiä IP-osoitteen sijasta <var>X_FORWARDED_FOR</var>-otsakkeen arvoilla. <br><em><strong>Varoitus:</strong> Ota tämä käyttöön vain, jos käytät välityspalvelinta, joka asettaa <var>X_FORWARDED_FOR</var>-otsakkeelle luotettavat arvot.</em>',
	'MAX_LOGIN_ATTEMPTS'			=> 'Kirjautumisyritysten enimmäismäärä käyttäjätunnusta kohden',
	'MAX_LOGIN_ATTEMPTS_EXPLAIN'	=> 'Kuinka monta kirjautumisyritystä yhdelle tilille sallitaan, ennen kuin roskapostinestotehtävä vaaditaan. Arvolla 0 tehtävää ei vaadita tilikohtaisesti.',
	'NO_IP_VALIDATION'				=> 'Ei mitään',
	'NO_REF_VALIDATION'				=> 'Ei mitään',
	'PASSWORD_TYPE'					=> 'Salasanan monimutkaisuus',
	'PASSWORD_TYPE_EXPLAIN'			=> 'Määrittää, kuinka monimutkainen salasanan on oltava, kun se asetetaan tai sitä muutetaan. Jokainen vaihtoehto sisältää myös edellisten vaihtoehtojen vaatimukset.',
	'PASS_TYPE_ALPHA'				=> 'Täytyy sisältää kirjaimia ja numeroita',
	'PASS_TYPE_ANY'					=> 'Ei vaatimuksia',
	'PASS_TYPE_CASE'				=> 'Täytyy sisältää ISOJA ja pieniä kirjaimia',
	'PASS_TYPE_SYMBOL'				=> 'Täytyy sisältää ISOJA ja pieniä kirjaimia sekä numeroita ja symboleita',
	'REF_HOST'						=> 'Varmenna vain isäntä',
	'REF_PATH'						=> 'Varmenna myös polku',
	'REFERRER_VALID'				=> 'Varmenna viittaaja',
	'REFERRER_VALID_EXPLAIN'		=> 'Jos tämä on käytössä, POST-pyynnön viittaaja tarkistetaan isännän ja skriptin polun mukaan. Tämä saattaa aiheuttaa ongelmia, jos keskustelufoorumi käyttää useaa osoitetta tai ulkopuolisia kirjautumisia.',
	'TPL_ALLOW_PHP'					=> 'Salli PHP:n käyttö mallipohjissa',
	'TPL_ALLOW_PHP_EXPLAIN'			=> 'Jos tämä vaihtoehto on käytössä, <code>PHP</code>- ja <code>INCLUDEPHP</code>-käskyt tunnistetaan mallipohjissa ja suoritetaan.',
	'UPLOAD_CERT_VALID'				=> 'Tarkista haettavan tiedoston varmenne',
	'UPLOAD_CERT_VALID_EXPLAIN'		=> 'Jos tämä on käytössä, toiselta sivustolta haettavien tiedostojen varmenteet tarkistetaan. Tämä vaatii, että CA-nippu on määritetty php.ini-tiedostosi asetuksessa <samp>openssl.cafile</samp> tai <samp>curl.cainfo</samp>.',
));

// Email Settings
$lang = array_merge($lang, array(
	'ACP_EMAIL_SETTINGS_EXPLAIN'	=> 'Näitä asetuksia käytetään keskustelufoorumin sähköpostitoimintoihin. Varmista, että antamasi sähköpostiosoite on kelvollinen, sillä palautettavista ja epäonnistuneista viesteistä tulee ilmoitus todennäköisesti juuri tähän osoitteeseen. Jos palvelimesi ei tarjoa PHP:n omaa sähköpostitoimintoa, voit lähettää viestit suoraan SMTP:n avulla. Tämä edellyttää sopivan palvelimen osoitetta (kysy tarvittaessa palveluntarjoajaltasi). Jos palvelin käyttää tunnistautumista (ja vain jos), syötä tarvittava käyttäjätunnus, salasana ja tunnistautumismenetelmä.',

	'ADMIN_EMAIL'					=> 'Sähköpostin lähettäjän osoite',
	'ADMIN_EMAIL_EXPLAIN'			=> 'Tätä käytetään kaikkien sähköpostiviestien lähettäjän osoitteena, teknisenä yhteysosoitteena. Sitä käytetään aina sähköpostien <samp>Sender</samp>-osoitteena.',
	'BOARD_EMAIL_FORM'				=> 'Käyttäjät voivat lähettää sähköpostia keskustelufoorumin kautta',
	'BOARD_EMAIL_FORM_EXPLAIN'		=> 'Tämä toiminto piilottaa käyttäjän sähköpostiosoitteen ja antaa käyttäjien lähettää sähköpostia keskustelufoorumin kautta.',
	'BOARD_HIDE_EMAILS'				=> 'Piilota sähköpostiosoitteet',
	'BOARD_HIDE_EMAILS_EXPLAIN'		=> 'Tämä toiminto pitää sähköpostiosoitteet täysin yksityisinä.',
	'CONTACT_EMAIL'					=> 'Ylläpidon sähköpostiosoite',
	'CONTACT_EMAIL_EXPLAIN'			=> 'Tätä osoitetta käytetään aina, kun tarvitaan yhteysosoite, esimerkiksi roskapostia ja virheilmoituksia varten. Sitä käytetään aina sähköpostien <samp>From</samp>- ja <samp>Reply-To</samp>-osoitteena.',
	'CONTACT_EMAIL_NAME'			=> 'Yhteystiedon nimi',
	'CONTACT_EMAIL_NAME_EXPLAIN'	=> 'Nimi, jonka sähköpostien vastaanottajat näkevät. Jos et halua käyttää nimeä, jätä tämä kenttä tyhjäksi.',
	'EMAIL_FORCE_SENDER'			=> 'Pakota lähettäjän sähköpostiosoite',
	'EMAIL_FORCE_SENDER_EXPLAIN'	=> 'Tämä asettaa <samp>Return-Path</samp>-osoitteeksi lähettäjän sähköpostiosoitteen paikallisen käyttäjän ja palvelimen nimen sijaan. Tämä asetus ei ole voimassa, kun käytössä on SMTP.<br><em><strong>Varoitus:</strong> Edellyttää, että käyttäjä, jonka oikeuksilla verkkopalvelin toimii, lisätään sendmailin asetuksissa luotettujen käyttäjien joukkoon.</em>',
	'EMAIL_PACKAGE_SIZE'			=> 'Sähköpostipaketin koko',
	'EMAIL_PACKAGE_SIZE_EXPLAIN'	=> 'Kuinka monta sähköpostia lähetetään yhdessä paketissa. Asetusta käytetään sisäisessä viestijonossa. Aseta tämä arvoon 0, jos ilmoitussähköpostien saapumisessa on ongelmia.',
	'EMAIL_MAX_CHUNK_SIZE'			=> 'Sähköpostin vastaanottajien enimmäismäärä',
	'EMAIL_MAX_CHUNK_SIZE_EXPLAIN'	=> 'Aseta tarvittaessa tämä arvo enintään siihen vastaanottajamäärään, jonka sähköpostipalvelimesi sallii yhdessä viestissä.',
	'EMAIL_SIG'						=> 'Sähköpostin allekirjoitus',
	'EMAIL_SIG_EXPLAIN'				=> 'Tämä teksti liitetään kaikkiin lähetettyihin sähköpostiviesteihin.',
	'ENABLE_EMAIL'					=> 'Ota keskustelufoorumin sähköpostitoiminnot käyttöön',
	'ENABLE_EMAIL_EXPLAIN'			=> 'Jos tämä on poissa käytöstä, keskustelufoorumi ei lähetä yhtäkään sähköpostiviestiä. <em>Huomaa, että käyttäjän ja ylläpitäjän suorittama tilin aktivointi edellyttää tämän asetuksen olevan käytössä. Jos aktivointiasetuksissa on valittu ”käyttäjä” tai ”ylläpitäjä”, tämän asetuksen poistaminen käytöstä estää rekisteröitymisen.</em>',
	'SEND_TEST_EMAIL'				=> 'Lähetä testisähköposti',
	'SEND_TEST_EMAIL_EXPLAIN'		=> 'Tämä lähettää testisähköpostin tilillesi määritettyyn sähköpostiosoitteeseen.',
	'SMTP_ALLOW_SELF_SIGNED'		=> 'Salli itse allekirjoitetut SSL-varmenteet',
	'SMTP_ALLOW_SELF_SIGNED_EXPLAIN'=> 'Salli yhteydet SMTP-palvelimelle, jossa on itse allekirjoitettu SSL-varmenne. <br><em><strong>Varoitus:</strong> Itse allekirjoitettujen SSL-varmenteiden salliminen voi vaarantaa tietoturvan.</em>',
	'SMTP_AUTH_METHOD'				=> 'SMTP:n tunnistautumismenetelmä',
	'SMTP_AUTH_METHOD_EXPLAIN'		=> 'Tätä käytetään vain, jos käyttäjätunnus/salasana on asetettu. Kysy palveluntarjoajaltasi, jos et ole varma, mitä menetelmää tulisi käyttää.',
	'SMTP_CRAM_MD5'					=> 'CRAM-MD5',
	'SMTP_DIGEST_MD5'				=> 'DIGEST-MD5',
	'SMTP_LOGIN'					=> 'LOGIN',
	'SMTP_PASSWORD'					=> 'SMTP-salasana',
	'SMTP_PASSWORD_EXPLAIN'			=> 'Anna salasana vain, jos SMTP-palvelin sitä vaatii.<br><em><strong>Varoitus:</strong> Tämä salasana tallennetaan tietokantaan tavallisena tekstinä, ja sen näkevät kaikki, joilla on pääsy tietokantaasi tai jotka voivat katsoa tätä asetussivua.</em>',
	'SMTP_PLAIN'					=> 'PLAIN',
	'SMTP_POP_BEFORE_SMTP'			=> 'POP-BEFORE-SMTP',
	'SMTP_PORT'						=> 'SMTP-palvelimen portti',
	'SMTP_PORT_EXPLAIN'				=> 'Vaihda tätä vain, jos tiedät SMTP-palvelimen toimivan toisessa portissa.',
	'SMTP_SERVER'					=> 'SMTP-palvelimen osoite',
	'SMTP_SERVER_EXPLAIN'			=> 'Älä anna protokollaa (<samp>ssl://</samp> tai <samp>tls://</samp>), ellei sähköpostipalvelusi tarjoaja niin ohjeista.',
	'SMTP_SETTINGS'					=> 'SMTP-asetukset',
	'SMTP_USERNAME'					=> 'SMTP-käyttäjätunnus',
	'SMTP_USERNAME_EXPLAIN'			=> 'Anna käyttäjätunnus vain, jos palvelin sitä vaatii.',
	'SMTP_VERIFY_PEER'				=> 'Tarkista SSL-varmenne',
	'SMTP_VERIFY_PEER_EXPLAIN'		=> 'Vaadi SMTP-palvelimen käyttämän SSL-varmenteen tarkistus. <br><em><strong>Varoitus:</strong> Yhdistäminen palvelimeen, jonka SSL-varmennetta ei ole tarkistettu, voi vaarantaa tietoturvan.</em>',
	'SMTP_VERIFY_PEER_NAME'			=> 'Tarkista SMTP-palvelimen nimi',
	'SMTP_VERIFY_PEER_NAME_EXPLAIN'	=> 'Vaadi SSL / TLS -yhteyttä käyttävien SMTP-palvelimien nimen tarkistus. <br><em><strong>Varoitus:</strong> Yhdistäminen palvelimiin, joiden nimeä ei ole tarkistettu, voi vaarantaa tietoturvan.</em>',
	'TEST_EMAIL_SENT'				=> 'Testisähköposti on lähetetty.<br>Jos et saanut sitä, tarkista sähköpostisi asetukset.<br><br>Jos tarvitset apua, vieraile <a href="https://www.phpbb.com/community/">phpBB:n tukifoorumilla</a>.',

	'USE_SMTP'						=> 'Käytä SMTP-palvelinta sähköpostin lähettämiseen',
	'USE_SMTP_EXPLAIN'				=> 'Valitse ”Kyllä”, jos haluat lähettää sähköpostit erillisen SMTP-palvelimen kautta etkä käytä paikallista sähköpostin lähetystä.',
));

// Jabber settings
$lang = array_merge($lang, array(
	'ACP_JABBER_SETTINGS_EXPLAIN'	=> 'Täällä voit ottaa Jabberin käyttöön ja hallita sen käyttöä pikaviestintään ja keskustelufoorumin ilmoituksiin. Jabber on avoimeen lähdekoodiin perustuva protokolla ja siksi kaikkien käytettävissä. Joissakin Jabber-palvelimissa on yhdyskäytäviä tai siirtopalveluja, joilla voit ottaa yhteyttä toisissa verkoissa oleviin käyttäjiin. Kaikki palvelimet eivät tarjoa kaikkia siirtopalveluja, ja protokollien muutokset voivat estää siirtopalvelujen toiminnan. Varmista, että syötät jo rekisteröidyn tilin tiedot. phpBB käyttää tässä antamiasi tietoja sellaisinaan.',

	'JAB_ALLOW_SELF_SIGNED'			=> 'Salli itse allekirjoitetut SSL-varmenteet',
	'JAB_ALLOW_SELF_SIGNED_EXPLAIN'	=> 'Salli yhteydet Jabber-palvelimelle, jossa on itse allekirjoitettu SSL-varmenne. <br><em><strong>Varoitus:</strong> Itse allekirjoitettujen SSL-varmenteiden salliminen voi vaarantaa tietoturvan.</em>',
	'JAB_ENABLE'					=> 'Ota Jabber käyttöön',
	'JAB_ENABLE_EXPLAIN'			=> 'Ottaa Jabber-viestinnän ja ilmoitukset käyttöön.',
	'JAB_GTALK_NOTE'				=> 'Huomaa, että GTalk ei toimi, koska <samp>dns_get_record</samp>-funktiota ei löytynyt. Tätä funktiota ei ole saatavilla PHP4-ympäristössä ja sitä ei ole Windows-alustalla. Tällä hetkellä se ei myöskään toimi BSD-järjestelmissä, joihin myös Mac OS kuuluu.',
	'JAB_PACKAGE_SIZE'				=> 'Jabber-paketin koko',
	'JAB_PACKAGE_SIZE_EXPLAIN'		=> 'Jabber lähettää näin monta viestiä yhdessä paketissa. Jos asetuksena on 0, viestit lähetetään välittömästi eikä niitä aseteta jonoon myöhempää lähetystä varten.',
	'JAB_PASSWORD'					=> 'Jabber-salasana',
	'JAB_PASSWORD_EXPLAIN'			=> '<em><strong>Varoitus:</strong> Tämä salasana tallennetaan tietokantaan tavallisena tekstinä, ja sen näkevät kaikki, joilla on pääsy tietokantaasi tai jotka voivat katsoa tätä asetussivua.</em>',
	'JAB_PORT'						=> 'Jabber-portti',
	'JAB_PORT_EXPLAIN'				=> 'Jätä tyhjäksi, ellet tiedä, että portti on jokin muu kuin 5222.',
	'JAB_SERVER'					=> 'Jabber-palvelin',
	'JAB_SERVER_EXPLAIN'			=> 'Katso %sjabber.org%s saadaksesi listan palvelimista.',
	'JAB_SETTINGS_CHANGED'			=> 'Jabber-asetukset on muutettu.',
	'JAB_USE_SSL'					=> 'Käytä SSL-yhteyttä',
	'JAB_USE_SSL_EXPLAIN'			=> 'Jos tämä on käytössä, yritetään käyttää suojattua yhteyttä. Käytettävä portti muutetaan arvoon 5223, jos portti 5222 on määritetty.',
	'JAB_USERNAME'					=> 'Jabber-käyttäjätunnus tai JID',
	'JAB_USERNAME_EXPLAIN'			=> 'Anna rekisteröity käyttäjätunnus tai kelvollinen JID. Käyttäjätunnuksen oikeellisuutta ei tarkisteta. Jos annat vain käyttäjätunnuksen, JID muodostetaan käyttäjätunnuksesta ja yllä määrittämästäsi palvelimesta. Muussa tapauksessa anna kelvollinen JID, esimerkiksi user@jabber.org.',
	'JAB_VERIFY_PEER'				=> 'Tarkista SSL-varmenne',
	'JAB_VERIFY_PEER_EXPLAIN'		=> 'Vaadi Jabber-palvelimen käyttämän SSL-varmenteen tarkistus. <br><em><strong>Varoitus:</strong> Yhdistäminen palvelimeen, jonka SSL-varmennetta ei ole tarkistettu, voi vaarantaa tietoturvan.</em>',
	'JAB_VERIFY_PEER_NAME'			=> 'Tarkista Jabber-palvelimen nimi',
	'JAB_VERIFY_PEER_NAME_EXPLAIN'	=> 'Vaadi SSL / TLS -yhteyttä käyttävien Jabber-palvelimien nimen tarkistus. <br><em><strong>Varoitus:</strong> Yhdistäminen palvelimiin, joiden nimeä ei ole tarkistettu, voi vaarantaa tietoturvan.</em>',
));
