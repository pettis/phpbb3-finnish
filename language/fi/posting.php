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
	'ADD_ATTACHMENT'			=> 'Lähetä liitetiedosto',
	'ADD_ATTACHMENT_EXPLAIN'	=> 'Jos haluat liittää yhden tai useamman tiedoston, anna tiedot alla.',
	'ADD_FILE'					=> 'Lisää tiedosto',
	'ADD_POLL'					=> 'Luo äänestys',
	'ADD_POLL_EXPLAIN'			=> 'Jos et halua lisätä viestiketjuun äänestystä, jätä kentät tyhjiksi.',
	'ALREADY_DELETED'			=> 'Pahoittelut, mutta viesti on jo poistettu.',
	'ATTACH_COMMENT_NO_EMOJIS'	=> 'Liitetiedoston kommentti sisältää kiellettyjä merkkejä (emoji).',
	'ATTACH_DISK_FULL'			=> 'Levyllä ei ole tarpeeksi tilaa tämän liitetiedoston tallentamiseen.',
	'ATTACH_QUOTA_REACHED'		=> 'Pahoittelut, mutta keskustelufoorumin liitetiedostokiintiö on täynnä.',
	'ATTACH_SIG'				=> 'Lisää allekirjoitus (allekirjoitusta voi muokata käyttäjän hallintapaneelissa)',

	'BBCODE_A_HELP'				=> 'Näytä liitetiedosto viestin yhteydessä: [attachment=]tiedostonimi.ext[/attachment]',
	'BBCODE_B_HELP'				=> 'Lihavointi: [b]Teksti[/b]',
	'BBCODE_C_HELP'				=> 'Koodi: [code]Koodi[/code]',
	'BBCODE_D_HELP'				=> 'Flash: [flash=width,height]http://url[/flash]',
	'BBCODE_F_HELP'				=> 'Fontin koko: [size=85]Pientä tekstiä[/size]',
	'BBCODE_IS_OFF'				=> '%sBBCode%s on <em>poissa käytöstä</em>',
	'BBCODE_IS_ON'				=> '%sBBCode%s on <em>käytössä</em>',
	'BBCODE_I_HELP'				=> 'Kursivointi: [i]Teksti[/i]',
	'BBCODE_L_HELP'				=> 'Lista: [list][*]Teksti[/list]',
	'BBCODE_LISTITEM_HELP'		=> 'Listan kohta: [*]teksti',
	'BBCODE_O_HELP'				=> 'Järjestetty lista: [list=1][*]Ensimmäinen kohta[/list] tai [list=a][*]Kohta a[/list]',
	'BBCODE_P_HELP'				=> 'Lisää kuva: [img]http://kuvan_osoite[/img]',
	'BBCODE_Q_HELP'				=> 'Lainaa tekstiä: [quote]Teksti[/quote]',
	'BBCODE_S_HELP'				=> 'Fontin väri: [color=red]Teksti[/color] tai [color=#FF0000]Teksti[/color]',
	'BBCODE_U_HELP'				=> 'Alleviivaus: [u]Teksti[/u]',
	'BBCODE_W_HELP'				=> 'Lisää URL: [url]http://url[/url] tai [url=http://url]Linkin teksti[/url]',
	'BBCODE_Y_HELP'				=> 'Lista: Lisää listan kohta',
	'BUMP_ERROR'				=> 'Et voi tönäistä tätä viestiketjua näin pian edellisen viestin jälkeen.',

	'CANNOT_DELETE_REPLIED'		=> 'Pahoittelut, mutta voit poistaa vain ne viestit, joihin ei ole vastattu.',
	'CANNOT_EDIT_POST_LOCKED'	=> 'Viesti on lukittu. Et voi muokata viestiä.',
	'CANNOT_EDIT_TIME'			=> 'Et voi enää muokata tai poistaa tätä viestiä.',
	'CANNOT_POST_ANNOUNCE'		=> 'Pahoittelut, mutta et voi lähettää tiedotteita.',
	'CANNOT_POST_STICKY'		=> 'Pahoittelut, mutta et voi lähettää kiinnitettyjä viestiketjuja.',
	'CHANGE_TOPIC_TO'			=> 'Vaihda viestiketjun tyypiksi',
	'CHARS_POST_CONTAINS'		=> array(
		1	=> 'Viestissäsi on %1$d merkki.',
		2	=> 'Viestissäsi on %1$d merkkiä.',
	),
	'CHARS_SIG_CONTAINS'		=> array(
		1	=> 'Allekirjoituksessasi on %1$d merkki.',
		2	=> 'Allekirjoituksessasi on %1$d merkkiä.',
	),
	'CLOSE_TAGS'				=> 'Sulje tagit',
	'CURRENT_TOPIC'				=> 'Nykyinen viestiketju',

	'DELETE_FILE'				=> 'Poista tiedosto',
	'DELETE_MESSAGE'			=> 'Poista viesti',
	'DELETE_MESSAGE_CONFIRM'	=> 'Haluatko varmasti poistaa tämän viestin?',
	'DELETE_OWN_POSTS'			=> 'Pahoittelut, mutta voit poistaa vain omia viestejäsi.',
	'DELETE_PERMANENTLY'		=> 'Poista pysyvästi',
	'DELETE_POST_CONFIRM'		=> 'Haluatko varmasti poistaa tämän viestin?',
	'DELETE_POST_PERMANENTLY_CONFIRM'	=> 'Haluatko varmasti <strong>poistaa pysyvästi</strong> tämän viestin?',
	'DELETE_POST_PERMANENTLY'	=> array(
		1	=> 'Poista tämä viesti pysyvästi, jolloin sitä ei voi palauttaa',
		2	=> 'Poista %1$d viestiä pysyvästi, jolloin niitä ei voi palauttaa',
	),
	'DELETE_POSTS_CONFIRM'		=> 'Haluatko varmasti poistaa nämä viestit?',
	'DELETE_POSTS_PERMANENTLY_CONFIRM'	=> 'Haluatko varmasti <strong>poistaa pysyvästi</strong> nämä viestit?',
	'DELETE_REASON'				=> 'Poiston syy',
	'DELETE_REASON_EXPLAIN'		=> 'Annettu poiston syy näkyy valvojille.',
	'DELETE_POST_WARN'			=> 'Poista tämä viesti',
	'DELETE_TOPIC_CONFIRM'		=> 'Haluatko varmasti poistaa tämän viestiketjun?',
	'DELETE_TOPIC_PERMANENTLY'	=> array(
		1	=> 'Poista tämä viestiketju pysyvästi, jolloin sitä ei voi palauttaa',
		2	=> 'Poista %1$d viestiketjua pysyvästi, jolloin niitä ei voi palauttaa',
	),
	'DELETE_TOPIC_PERMANENTLY_CONFIRM'	=> 'Haluatko varmasti <strong>poistaa pysyvästi</strong> tämän viestiketjun?',
	'DELETE_TOPICS_CONFIRM'		=> 'Haluatko varmasti poistaa nämä viestiketjut?',
	'DELETE_TOPICS_PERMANENTLY_CONFIRM'	=> 'Haluatko varmasti <strong>poistaa pysyvästi</strong> nämä viestiketjut?',
	'DISABLE_BBCODE'			=> 'Poista BBCode käytöstä',
	'DISABLE_MAGIC_URL'			=> 'Älä käsittele linkkejä automaattisesti',
	'DISABLE_SMILIES'			=> 'Poista hymiöt käytöstä',
	'DISALLOWED_CONTENT'		=> 'Tiedoston lähetys hylättiin, koska lähetetty tiedosto tunnistettiin mahdolliseksi hyökkäysvektoriksi.',
	'DISALLOWED_EXTENSION'		=> 'Tiedoston tunniste %s ei ole sallittu.',
	'DRAFT_LOADED'				=> 'Luonnos on ladattu kirjoituskenttään. Voit nyt viimeistellä viestisi.<br />Luonnoksesi poistetaan, kun olet lähettänyt viestin.',
	'DRAFT_LOADED_PM'			=> 'Luonnos on ladattu viestikenttään. Voit nyt viimeistellä yksityisviestisi.<br />Luonnoksesi poistetaan, kun olet lähettänyt viestin.',
	'DRAFT_SAVED'				=> 'Luonnos on tallennettu.',
	'DRAFT_TITLE'				=> 'Luonnoksen otsikko',

	'EDIT_REASON'				=> 'Viestin muokkauksen syy',
	'EMPTY_FILEUPLOAD'			=> 'Lähetetty tiedosto on tyhjä.',
	'EMPTY_MESSAGE'				=> 'Kirjoita viesti.',
	'EMPTY_REMOTE_DATA'			=> 'Tiedostoa ei voitu hakea. Yritä lähettää tiedosto käsin.',

	'FLASH_IS_OFF'				=> '[flash] on <em>poissa käytöstä</em>',
	'FLASH_IS_ON'				=> '[flash] on <em>käytössä</em>',
	'FLOOD_ERROR'				=> 'Et voi lähettää uutta viestiä näin pian edellisen jälkeen.',
	'FONT_COLOR'				=> 'Fontin väri',
	'FONT_COLOR_HIDE'			=> 'Piilota fontin värit',
	'FONT_HUGE'					=> 'Erittäin suuri',
	'FONT_LARGE'				=> 'Suuri',
	'FONT_NORMAL'				=> 'Normaali',
	'FONT_SIZE'					=> 'Fontin koko',
	'FONT_SMALL'				=> 'Pieni',
	'FONT_TINY'					=> 'Erittäin pieni',

	'GENERAL_UPLOAD_ERROR'		=> 'Liitetiedostoa ei voitu lähettää kohteeseen %s.',

	'IMAGES_ARE_OFF'			=> '[img] on <em>poissa käytöstä</em>',
	'IMAGES_ARE_ON'				=> '[img] on <em>käytössä</em>',
	'INVALID_FILENAME'			=> 'Tiedostonimi %s ei kelpaa.',

	'LOAD'						=> 'Lataa',
	'LOAD_DRAFT'				=> 'Lataa luonnos',
	'LOAD_DRAFT_EXPLAIN'		=> 'Täällä voit valita luonnoksen, jonka kirjoittamista haluat jatkaa. Nykyinen viestisi hylätään ja kaikki sen nykyinen sisältö poistetaan. Voit katsella, muokata ja poistaa luonnoksia käyttäjän hallintapaneelissa.',
	'LOGIN_EXPLAIN_BUMP'		=> 'Sinun täytyy kirjautua sisään, ennen kuin voit tönäistä viestiketjuja tällä alueella.',
	'LOGIN_EXPLAIN_DELETE'		=> 'Sinun täytyy kirjautua sisään, ennen kuin voit poistaa viestejä tällä alueella.',
	'LOGIN_EXPLAIN_SOFT_DELETE'	=> 'Sinun täytyy kirjautua sisään, ennen kuin voit piilottaa viestejä tällä alueella.',
	'LOGIN_EXPLAIN_POST'		=> 'Sinun täytyy kirjautua sisään, ennen kuin voit kirjoittaa viestejä tällä alueella.',
	'LOGIN_EXPLAIN_QUOTE'		=> 'Sinun täytyy kirjautua sisään, ennen kuin voit lainata viestejä tällä alueella.',
	'LOGIN_EXPLAIN_REPLY'		=> 'Sinun täytyy kirjautua sisään, ennen kuin voit vastata viestiketjuihin tällä alueella.',

	'MAX_ATTACHMENT_FILESIZE'	=> 'Liitetiedoston enimmäiskoko: %s.',
	'MAX_FONT_SIZE_EXCEEDED'	=> 'Fontin enimmäiskoko on %d.',
	'MAX_FLASH_HEIGHT_EXCEEDED'	=> array(
		1	=> 'Flash-tiedosto voi olla enintään %d pikselin korkuinen.',
		2	=> 'Flash-tiedostot voivat olla enintään %d pikseliä korkeita.',
	),
	'MAX_FLASH_WIDTH_EXCEEDED'	=> array(
		1	=> 'Flash-tiedosto voi olla enintään %d pikselin levyinen.',
		2	=> 'Flash-tiedostot voivat olla enintään %d pikseliä leveitä.',
	),
	'MAX_IMG_HEIGHT_EXCEEDED'	=> array(
		1	=> 'Kuvatiedosto voi olla enintään %1$d pikselin korkuinen.',
		2	=> 'Kuvatiedostot voivat olla enintään %1$d pikseliä korkeita.',
	),
	'MAX_IMG_WIDTH_EXCEEDED'	=> array(
		1	=> 'Kuvatiedosto voi olla enintään %d pikselin levyinen.',
		2	=> 'Kuvatiedostot voivat olla enintään %d pikseliä leveitä.',
	),

	'MESSAGE_BODY_EXPLAIN'		=> array(
		0	=> '', // zero means no limit, so we don't view a message here.
		1	=> 'Kirjoita viesti. Siinä voi olla enintään <strong>%d</strong> merkki.',
		2	=> 'Kirjoita viesti. Siinä voi olla enintään <strong>%d</strong> merkkiä.',
	),
	'MESSAGE_DELETED'			=> 'Viestisi on poistettu.',
	'MORE_SMILIES'				=> 'Näytä lisää hymiöitä',

	'NOTIFY_REPLY'				=> 'Ilmoita minulle, kun viestiketjuun vastataan',
	'NOT_UPLOADED'				=> 'Tiedoston lähetys epäonnistui.',
	'NO_DELETE_POLL_OPTIONS'	=> 'Et voi poistaa olemassa olevia äänestysvaihtoehtoja.',
	'NO_PM_ICON'				=> 'Ei yksityisviestin kuvaketta',
	'NO_POLL_TITLE'				=> 'Anna äänestykselle otsikko.',
	'NO_POST'					=> 'Pyytämääsi viestiä ei ole olemassa.',
	'NO_POST_MODE'				=> 'Viestin tilaa ei ole määritelty.',
	'NO_TEMP_DIR'				=> 'Väliaikaishakemistoa ei löytynyt tai sinne ei voi kirjoittaa.',

	'PARTIAL_UPLOAD'			=> 'Tiedosto lähetettiin vain osittain.',
	'PHP_UPLOAD_STOPPED'		=> 'PHP-laajennus keskeytti tiedoston lähetyksen.',
	'PHP_SIZE_NA'				=> 'Liitetiedosto on liian suuri.<br />PHP:n php.ini-tiedostossa määrittämää enimmäiskokoa ei voitu selvittää.',
	'PHP_SIZE_OVERRUN'			=> 'Liitetiedosto on liian suuri. Lähetettävän tiedoston enimmäiskoko on %1$d %2$s.<br />Huomaa, että tämä asetetaan php.ini-tiedostossa eikä sitä voi ohittaa.',
	'PLACE_INLINE'				=> 'Näytä viestin yhteydessä',
	'POLL_DELETE'				=> 'Poista äänestys',
	'POLL_FOR'					=> 'Äänestys on voimassa',
	'POLL_FOR_EXPLAIN'			=> 'Anna 0, jos haluat äänestyksen olevan voimassa toistaiseksi.',
	'POLL_MAX_OPTIONS'			=> 'Kuinka monta vaihtoehtoa käyttäjä voi valita',
	'POLL_MAX_OPTIONS_EXPLAIN'	=> 'Tämä on vaihtoehtojen määrä, jonka jokainen käyttäjä voi valita äänestäessään.',
	'POLL_OPTIONS'				=> 'Äänestyksen vaihtoehdot',
	'POLL_OPTIONS_EXPLAIN'		=> array(
		1	=> 'Kirjoita jokainen vaihtoehto omalle rivilleen. Voit antaa <strong>%d</strong> vaihtoehdon.',
		2	=> 'Kirjoita jokainen vaihtoehto omalle rivilleen. Voit antaa enintään <strong>%d</strong> vaihtoehtoa.',
	),
	'POLL_OPTIONS_EDIT_EXPLAIN'		=> array(
		1	=> 'Kirjoita jokainen vaihtoehto omalle rivilleen. Voit antaa <strong>%d</strong> vaihtoehdon. Jos poistat tai lisäät vaihtoehtoja, kaikki aikaisemmat äänet nollautuvat.',
		2	=> 'Kirjoita jokainen vaihtoehto omalle rivilleen. Voit antaa enintään <strong>%d</strong> vaihtoehtoa. Jos poistat tai lisäät vaihtoehtoja, kaikki aikaisemmat äänet nollautuvat.',
	),
	'POLL_QUESTION'				=> 'Äänestyksen kysymys',
	'POLL_TITLE_TOO_LONG'		=> 'Äänestyksen otsikossa tulee olla alle 100 merkkiä.',
	'POLL_TITLE_COMP_TOO_LONG'	=> 'Äänestyksen otsikon käsitelty koko on liian suuri. Harkitse BBCoden ja hymiöiden poistamista.',
	'POLL_VOTE_CHANGE'			=> 'Salli uudelleen äänestäminen',
	'POLL_VOTE_CHANGE_EXPLAIN'	=> 'Jos tämä on käytössä, käyttäjät voivat vaihtaa ääntään.',
	'POSTED_ATTACHMENTS'		=> 'Lähetetyt liitetiedostot',
	'POST_APPROVAL_NOTIFY'		=> 'Saat ilmoituksen, kun viestisi on hyväksytty.',
	'POST_CONFIRMATION'			=> 'Viestin vahvistus',
	'POST_CONFIRM_EXPLAIN'		=> 'Automaattisten viestien lähettämisen estämiseksi keskustelufoorumi edellyttää vahvistuskoodin syöttämistä. Koodi näkyy alla olevassa kuvassa. Jos sinulla on näkövamma tai et muuten pysty lukemaan koodia, ota yhteyttä keskustelufoorumin %sylläpitäjään%s.',
	'POST_DELETED'				=> 'Viesti on poistettu.',
	'POST_EDITED'				=> 'Viestiä on muokattu.',
	'POST_EDITED_MOD'			=> 'Viestiä on muokattu, mutta valvojan täytyy hyväksyä se, ennen kuin se näkyy julkisesti.',
	'POST_GLOBAL'				=> 'Yleistiedote',
	'POST_ICON'					=> 'Viestin kuvake',
	'POST_NORMAL'				=> 'Normaali',
	'POST_REVIEW'				=> 'Viestin tarkistus',
	'POST_REVIEW_EDIT'			=> 'Viestin tarkistus',
	'POST_REVIEW_EDIT_EXPLAIN'	=> 'Toinen käyttäjä on muokannut tätä viestiä sillä aikaa, kun itse muokkasit sitä. Voit halutessasi tarkistaa viestin nykyisen version ja muuttaa omia muokkauksiasi.',
	'POST_REVIEW_EXPLAIN'		=> 'Tähän viestiketjuun on tullut ainakin yksi uusi viesti. Voit halutessasi tarkistaa viestisi sen valossa.',
	'POST_STORED'				=> 'Viestisi on lähetetty.',
	'POST_STORED_MOD'			=> 'Viestisi on lähetetty, mutta valvojan täytyy hyväksyä se, ennen kuin se näkyy julkisesti.',
	'POST_TOPIC_AS'				=> 'Lähetä viestiketju tyyppinä',
	'PROGRESS_BAR'				=> 'Edistymispalkki',

	'QUOTE_DEPTH_EXCEEDED'		=> array(
		1	=> 'Voit käyttää enintään %d sisäkkäisen lainauksen.',
		2	=> 'Voit käyttää enintään %d sisäkkäistä lainausta.',
	),
	'QUOTE_NO_NESTING'			=> 'Et voi tehdä sisäkkäisiä lainauksia.',

	'REMOTE_UPLOAD_TIMEOUT'		=> 'Antamaasi tiedostoa ei voitu hakea, koska pyyntö aikakatkaistiin.',
	'SAVE'						=> 'Tallenna',
	'SAVE_DATE'					=> 'Tallennettu',
	'SAVE_DRAFT'				=> 'Tallenna luonnos',
	'SAVE_DRAFT_CONFIRM'		=> 'Huomaa, että luonnokset sisältävät vain viestin otsikon ja sisällön. Kaikki muut ominaisuudet poistetaan. Haluatko tallentaa luonnoksen nyt?',
	'SMILIES'					=> 'Hymiöt',
	'SMILIES_ARE_OFF'			=> 'Hymiöt ovat <em>poissa käytöstä</em>',
	'SMILIES_ARE_ON'			=> 'Hymiöt ovat <em>käytössä</em>',
	'STICKY_ANNOUNCE_TIME_LIMIT'=> 'Kiinnitetyn viestiketjun/tiedotteen/yleistiedotteen voimassaoloaika',
	'STICK_TOPIC_FOR'			=> 'Kiinnityksen kesto',
	'STICK_TOPIC_FOR_EXPLAIN'	=> 'Anna 0, jos haluat kiinnityksen, tiedotteen tai yleistiedotteen olevan voimassa toistaiseksi. Huomaa, että tämä luku on suhteessa viestin päiväykseen.',
	'STYLES_TIP'				=> 'Vinkki: muotoilun voi lisätä nopeasti valittuun tekstiin.',

	'TOO_FEW_CHARS'				=> 'Viestissäsi on liian vähän merkkejä.',
	'TOO_FEW_CHARS_LIMIT'		=> array(
		1	=> 'Viestissä pitää olla vähintään %1$d merkki.',
		2	=> 'Viestissä pitää olla vähintään %1$d merkkiä.',
	),
	'TOO_FEW_POLL_OPTIONS'		=> 'Äänestykselle täytyy antaa ainakin kaksi vaihtoehtoa.',
	'TOO_MANY_ATTACHMENTS'		=> 'Liitetiedostoa ei voi lisätä. Liitetiedostojen enimmäismäärä on %d.',
	'TOO_MANY_CHARS'			=> 'Viestissäsi on liian monta merkkiä.',
	'TOO_MANY_CHARS_LIMIT'		=> array(
		2	=> 'Viestissä saa olla enintään %1$d merkkiä.',
	),
	'TOO_MANY_POLL_OPTIONS'		=> 'Yritit lisätä liian monta äänestysvaihtoehtoa.',
	'TOO_MANY_SMILIES'			=> 'Viestissäsi on liian monta hymiötä. Hymiöiden enimmäismäärä on %d.',
	'TOO_MANY_URLS'				=> 'Viestissäsi on liian monta linkkiä. Linkkien enimmäismäärä on %d.',
	'TOO_MANY_USER_OPTIONS'		=> 'Käyttäjän valittavissa olevien vaihtoehtojen määrä ei voi olla suurempi kuin äänestyksen vaihtoehtojen määrä.',
	'TOPIC_BUMPED'				=> 'Viestiketju on tönäisty päällimmäiseksi.',

	'UNAUTHORISED_BBCODE'		=> 'Et voi käyttää seuraavia BBCode-tageja: %s.',
	'UNSUPPORTED_CHARACTERS_MESSAGE'	=> 'Viestissäsi on seuraavia merkkejä, joita ei tueta:<br />%s',
	'UNSUPPORTED_CHARACTERS_SUBJECT'	=> 'Otsikossasi on seuraavia merkkejä, joita ei tueta:<br />%s',
	'UPDATE_COMMENT'			=> 'Päivitä kommentti',
	'URL_INVALID'				=> 'Antamasi URL-osoite ei kelpaa.',
	'URL_NOT_FOUND'				=> 'Annettua tiedostoa ei löytynyt.',
	'URL_IS_OFF'				=> '[url] on <em>poissa käytöstä</em>',
	'URL_IS_ON'					=> '[url] on <em>käytössä</em>',
	'USER_CANNOT_BUMP'			=> 'Et voi tönäistä viestiketjuja tällä alueella.',
	'USER_CANNOT_DELETE'		=> 'Et voi poistaa viestejä tällä alueella.',
	'USER_CANNOT_EDIT'			=> 'Et voi muokata viestejä tällä alueella.',
	'USER_CANNOT_REPLY'			=> 'Et voi vastata viesteihin tällä alueella.',
	'USER_CANNOT_FORUM_POST'	=> 'Et voi suorittaa viesteihin liittyviä toimintoja tällä alueella, koska alueen tyyppi ei tue sitä.',

	'VIEW_MESSAGE'				=> '%sNäytä lähettämäsi viesti%s',
	'VIEW_PRIVATE_MESSAGE'		=> '%sNäytä lähettämäsi yksityisviesti%s',

	'WRONG_FILESIZE'			=> 'Tiedosto on liian suuri. Enimmäiskoko on %1$d %2$s.',
	'WRONG_SIZE'				=> 'Kuvan täytyy olla vähintään %1$s leveä, %2$s korkea ja enintään %3$s leveä ja %4$s korkea. Lähettämäsi kuva on %5$s leveä ja %6$s korkea.',
));
