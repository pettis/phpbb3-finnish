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
	'ACP_ATTACHMENT_SETTINGS_EXPLAIN'	=> 'Täällä voit asettaa liitetiedostojen yleisimmät asetukset ja tiettyjen kategorioiden mukaan kulkevat asetukset.',
	'ACP_EXTENSION_GROUPS_EXPLAIN'		=> 'Täällä voit lisätä, poistaa, muokata tai poistaa käytöstä tunnisteryhmiä. Muita vaihtoehtoja ovat erikoiskategorian liittäminen ryhmään, latausmekanismin muuttaminen sekä latauskuvakkeen määrittäminen, joka näytetään ryhmään kuuluvan liitetiedoston edessä.',
	'ACP_MANAGE_EXTENSIONS_EXPLAIN'		=> 'Täällä voit hallita sallimiasi tiedoston tunnisteita. Ota tunnisteet käyttöön tunnisteryhmien hallinnassa. Suosittelemme painokkaasti, että et salli skriptien tunnisteita (kuten <code>php</code>, <code>php3</code>, <code>php4</code>, <code>phtml</code>, <code>pl</code>, <code>cgi</code>, <code>py</code>, <code>rb</code>, <code>asp</code>, <code>aspx</code> ja niin edelleen…).',
	'ACP_ORPHAN_ATTACHMENTS_EXPLAIN'	=> 'Täällä näet orvot tiedostot. Niitä syntyy useimmiten silloin, kun käyttäjä liittää tiedostoja mutta ei lähetä viestiä. Voit poistaa tiedostot tai liittää ne olemassa oleviin viesteihin. Viestiin liittäminen vaatii kelvollisen viestin ID:n, joka sinun täytyy selvittää itse. Toiminto liittää jo palvelimelle siirretyn liitetiedoston antamaasi viestiin.',
	'ADD_EXTENSION'						=> 'Lisää tunniste',
	'ADD_EXTENSION_GROUP'				=> 'Lisää tunnisteryhmä',
	'ADMIN_UPLOAD_ERROR'				=> 'Liitetiedostoa lisättäessä tapahtuneet virheet: %s.',
	'ALLOWED_FORUMS'					=> 'Sallitut alueet',
	'ALLOWED_FORUMS_EXPLAIN'			=> 'Määritettyjen tiedoston tunnisteiden mukaisia liitetiedostoja voi lähettää valituilla alueilla (tai kaikilla alueilla, jos se on valittu).',
	'ALLOWED_IN_PM_POST'				=> 'Sallittu',
	'ALLOW_ATTACHMENTS'					=> 'Salli liitetiedostot',
	'ALLOW_ALL_FORUMS'					=> 'Salli kaikille alueille',
	'ALLOW_IN_PM'						=> 'Sallittu yksityisviesteissä',
	'ALLOW_PM_ATTACHMENTS'				=> 'Salli liitetiedostot yksityisviesteissä',
	'ALLOW_SELECTED_FORUMS'				=> 'Vain alapuolella valittuihin alueisiin',
	'ASSIGNED_EXTENSIONS'				=> 'Määritellyt tunnisteet',
	'ASSIGNED_GROUP'					=> 'Määritelty tunnisteryhmä',
	'ATTACH_EXTENSIONS_URL'				=> 'Tunnisteet',
	'ATTACH_EXT_GROUPS_URL'				=> 'Tunnisteryhmät',
	'ATTACH_ID'							=> 'ID',
	'ATTACH_MAX_FILESIZE'				=> 'Tiedoston enimmäiskoko',
	'ATTACH_MAX_FILESIZE_EXPLAIN'		=> 'Tiedoston enimmäiskoko. Nolla tarkoittaa rajoittamatonta kokoa tässä ohjelmassa, mutta palvelimen PHP-asetukset asettavat silti omat rajoituksensa tiedoston koolle.',
	'ATTACH_MAX_PM_FILESIZE'			=> 'Tiedoston enimmäiskoko yksityisviesteissä',
	'ATTACH_MAX_PM_FILESIZE_EXPLAIN'	=> 'Tiedoston enimmäiskoko yksityisviestissä. Nolla on rajoittamaton.',
	'ATTACH_ORPHAN_URL'					=> 'Orvot liitetiedostot',
	'ATTACH_POST_ID'					=> 'Viestin ID',
	'ATTACH_POST_TYPE'					=> 'Viestin tyyppi',
	'ATTACH_QUOTA'						=> 'Maksimi liitetiedostoille varattu levytila',
	'ATTACH_QUOTA_EXPLAIN'				=> 'Liitetiedostoille koko keskustelufoorumilla käytettävissä oleva enimmäislevytila, 0 on rajoittamaton.',
	'ATTACH_TO_POST'					=> 'Liitä tiedosto viestiin',

	'CAT_IMAGES'				=> 'Kuvat',
	'CHECK_CONTENT'				=> 'Tarkista liitetiedosto',
	'CHECK_CONTENT_EXPLAIN'		=> 'Joitakin selaimia voi huijata olettamaan tiedoston sisältävän vääränlaisen mime-tyypin. Tämä vaihtoehto varmistaa, että tällaiset tiedostot hylätään.',
	'CREATE_GROUP'				=> 'Luo uusi ryhmä',
	'CREATE_THUMBNAIL'			=> 'Luo pienoiskuva',
	'CREATE_THUMBNAIL_EXPLAIN'	=> 'Luo pienoiskuva aina, kun se on mahdollista.',

	'DEFINE_ALLOWED_IPS'			=> 'Määritä sallitut IP:t/isäntänimet',
	'DEFINE_DISALLOWED_IPS'			=> 'Määritä kielletyt IP:t/isäntänimet',
	'DOWNLOAD_ADD_IPS_EXPLAIN'		=> 'Jos haluat määrittää useita IP-osoitteita tai isäntänimiä, kirjoita jokainen omalle rivilleen. IP-osoitealueen voit määrittää erottamalla alun ja lopun yhdysmerkillä (-), ja jokerimerkkinä voit käyttää merkkiä ”*”.',
	'DOWNLOAD_REMOVE_IPS_EXPLAIN'	=> 'Voit poistaa useita IP-osoitteita (tai kumota niiden poissulkemisen) kerralla käyttämällä tietokoneellesi ja selaimellesi sopivaa hiiren ja näppäimistön yhdistelmää. Poissuljetut IP-osoitteet näkyvät sinisellä taustalla.',
	'DISPLAY_INLINED'				=> 'Näytä kuvat viesteissä',
	'DISPLAY_INLINED_EXPLAIN'		=> 'Jos asetus on ”Ei”, liitetiedostoina olevat kuvat näytetään linkkeinä.',
	'DISPLAY_ORDER'					=> 'Liitetiedostojen näyttämisjärjestys',
	'DISPLAY_ORDER_EXPLAIN'			=> 'Näytä liitetiedostot aikajärjestyksessä.',

	'EDIT_EXTENSION_GROUP'			=> 'Muokkaa tunnisteryhmää',
	'EXCLUDE_ENTERED_IP'			=> 'Ota tämä käyttöön jättääksesi IP-osoitteen/isäntänimen huomioimatta.',
	'EXCLUDE_FROM_ALLOWED_IP'		=> 'Jätä IP-osoite huomioimatta sallituissa IP-osoitteissa ja isäntänimissä',
	'EXCLUDE_FROM_DISALLOWED_IP'	=> 'Jätä IP-osoite huomioimatta kielletyissä IP-osoitteissa ja isäntänimissä',
	'EXTENSIONS_UPDATED'			=> 'Tunniste on päivitetty.',
	'EXTENSION_EXIST'				=> 'Tunniste %s on jo olemassa.',
	'EXTENSION_GROUP'				=> 'Tunnisteryhmä',
	'EXTENSION_GROUPS'				=> 'Tunnisteryhmät',
	'EXTENSION_GROUP_DELETED'		=> 'Tunnisteryhmä on poistettu.',
	'EXTENSION_GROUP_EXIST'			=> 'Tunnisteryhmä %s on jo olemassa.',

	'EXT_GROUP_ARCHIVES'			=> 'Arkistot',
	'EXT_GROUP_DOCUMENTS'			=> 'Dokumentit',
	'EXT_GROUP_DOWNLOADABLE_FILES'	=> 'Ladattavat tiedostot',
	'EXT_GROUP_IMAGES'				=> 'Kuvat',
	'EXT_GROUP_PLAIN_TEXT'			=> 'Pelkkä teksti',

	'FILES_GONE'			=> 'Kaikkia poistettavia liitetiedostoja ei löydy, ne on saatettu jo poistaa. Löytyneet liitetiedostot poistettu.',
	'FILES_STATS_WRONG'		=> 'Tiedostotilastosi ovat todennäköisesti epätarkat, ja ne täytyy synkronoida uudelleen. Todelliset arvot: liitetiedostoja = %1$d, liitetiedostojen koko yhteensä = %2$s.<br />Synkronoi ne napsauttamalla %3$stästä%4$s.',

	'GO_TO_EXTENSIONS'		=> 'Mene tunnisteiden hallintaan',
	'GROUP_NAME'			=> 'Ryhmän nimi',

	'IMAGE_LINK_SIZE'			=> 'Kuvalinkin koko',
	'IMAGE_LINK_SIZE_EXPLAIN'	=> 'Näytä liitetiedostona oleva kuva tekstilinkkinä, jos kuva on tätä suurempi. Voit poistaa toiminnon käytöstä asettamalla arvoiksi 0px kertaa 0px.',
	'IMAGE_QUALITY'				=> 'Ladattujen kuvaliitetiedostojen laatu (vain JPEG)',
	'IMAGE_QUALITY_EXPLAIN'		=> 'Anna arvo väliltä 50% (pienempi kuvatiedoston koko) ja 90% (parempi laatu). Yli 90% laatu kasvattaa kuvatiedoston kokoa, eikä se ole käytössä. Asetus on käytössä vain jos sallitun kuvakoon asetus on jokin muu kuin 0px leveä ja 0px korkea.',
	'IMAGE_STRIP_METADATA'		=> 'Poista kuvien metatiedot (vain JPEG)',
	'IMAGE_STRIP_METADATA_EXPLAIN'	=> 'Poista Exif-metatiedot, kuten kuvaajan nimi, GPS-koordinaatit ja kameran tiedot. Asetus on käytössä vain jos sallitun kuvakoon asetus on jokin muu kuin 0px leveä ja 0px korkea.',

	'MAX_ATTACHMENTS'				=> 'Liitetiedostojen enimmäismäärä viestissä',
	'MAX_ATTACHMENTS_PM'			=> 'Liitetiedostojen enimmäismäärä yksityisviestissä',
	'MAX_EXTGROUP_FILESIZE'			=> 'Tiedoston enimmäiskoko',
	'MAX_IMAGE_SIZE'				=> 'Kuvan enimmäiskoko',
	'MAX_IMAGE_SIZE_EXPLAIN'		=> 'Liitetiedostoina olevien kuvien enimmäismitat. phpBB voi yrittää pienentää kuvat automaattisesti ennen lähettämistä näihin enimmäismittoihin. Voit poistaa mittojen tarkistuksen ja automaattisen pienentämisen käytöstä asettamalla molemmiksi arvoiksi 0px kertaa 0px.',
	'MAX_THUMB_WIDTH'				=> 'Pienoiskuvan enimmäisleveys/-korkeus pikseleinä',
	'MAX_THUMB_WIDTH_EXPLAIN'		=> 'Luotu pienoiskuva ei ylitä tässä asetettua leveyttä.',
	'MIN_THUMB_FILESIZE'			=> 'Pienoiskuvan tiedoston vähimmäiskoko',
	'MIN_THUMB_FILESIZE_EXPLAIN'	=> 'Älä luo pienoiskuvaa tätä pienemmille kuville.',
	'MODE_INLINE'					=> 'Viestissä',
	'MODE_PHYSICAL'					=> 'Fyysinen',

	'NOT_ALLOWED_IN_PM'			=> 'Sallittu vain viesteissä',
	'NOT_ALLOWED_IN_PM_POST'	=> 'Ei sallittu',
	'NOT_ASSIGNED'				=> 'Ei määritelty',
	'NO_ATTACHMENTS'			=> 'Tältä ajanjaksolta ei löytynyt liitetiedostoja.',
	'NO_EXT_GROUP'				=> 'Ei mitään',
	'NO_EXT_GROUP_ALLOWED_PM'	=> 'Yksityisviesteille ei ole <a href="%s">sallittuja tunnisteryhmiä</a>.',
	'NO_EXT_GROUP_ALLOWED_POST'	=> 'Viesteille ei ole <a href="%s">sallittuja tunnisteryhmiä</a>.',
	'NO_EXT_GROUP_NAME'			=> 'Ryhmän nimeä ei ole annettu',
	'NO_EXT_GROUP_SPECIFIED'	=> 'Tunnisteryhmää ei ole määritelty.',
	'NO_FILE_CAT'				=> 'Ei mitään',
	'NO_IMAGE'					=> 'Ei kuvaa',
	'NO_UPLOAD_DIR'				=> 'Antamaasi hakemistoa liitetiedostoille ei löytynyt.',
	'NO_WRITE_UPLOAD'			=> 'Antamaasi liitetiedostojen hakemistoon ei voitu kirjoittaa. Ole hyvä ja muuta hakemiston oikeuksia salliaksesi palvelimen kirjoittamisen.',

	'ONLY_ALLOWED_IN_PM'	=> 'Sallittu vain yksityisviesteissä',
	'ORDER_ALLOW_DENY'		=> 'Salli',
	'ORDER_DENY_ALLOW'		=> 'Kiellä',

	'REMOVE_ALLOWED_IPS'			=> 'Poista <em>sallittuja</em> IP-osoitteita/isäntänimiä tai kumoa niiden poissulkeminen',
	'REMOVE_DISALLOWED_IPS'			=> 'Poista <em>kiellettyjä</em> IP-osoitteita/isäntänimiä tai kumoa niiden poissulkeminen',
	'RESYNC_FILES_STATS_CONFIRM'	=> 'Haluatko varmasti synkronoida tiedostojen tilatiedot?',

	'SECURE_ALLOW_DENY'				=> 'Sallittu/kielletty lista',
	'SECURE_ALLOW_DENY_EXPLAIN'		=> 'Muuta sallittujen ja kiellettyjen osoitteiden listan oletustoiminta, kun turvalliset lataukset ovat käytössä, <strong>sallittujen listaksi</strong> (Salli) tai <strong>kiellettyjen listaksi</strong> (Kiellä).',
	'SECURE_DOWNLOADS'				=> 'Ota turvalliset lataukset käyttöön',
	'SECURE_DOWNLOADS_EXPLAIN'		=> 'Mikäli tämä on käytössä, lataukset on rajoitettu määrittämiisi IP-osoitteisiin ja isäntänimiin.',
	'SECURE_DOWNLOAD_NOTICE'		=> 'Turvalliset lataukset eivät ole käytössä. Alla olevat asetukset tulevat voimaan, kun otat turvalliset lataukset käyttöön.',
	'SECURE_DOWNLOAD_UPDATE_SUCCESS'=> 'IP-osoitteiden lista on päivitetty onnistuneesti.',
	'SECURE_EMPTY_REFERRER'			=> 'Salli tyhjä viittaaja',
	'SECURE_EMPTY_REFERRER_EXPLAIN'	=> 'Turvalliset lataukset perustuvat viittaajiin. Haluatko sallia latauksen heille, jotka piilottavat viittauksensa?',
	'SETTINGS_CAT_IMAGES'			=> 'Kuvakategorian asetukset',
	'SPECIAL_CATEGORY'				=> 'Erikoiskategoria',
	'SPECIAL_CATEGORY_EXPLAIN'		=> 'Erikoiskategoriat eroavat muista siinä, kuinka ne esitetään viestien yhteydessä.',
	'SUCCESSFULLY_UPLOADED'			=> 'Siirto onnistui.',
	'SUCCESS_EXTENSION_GROUP_ADD'	=> 'Tunnisteryhmä on lisätty.',
	'SUCCESS_EXTENSION_GROUP_EDIT'	=> 'Tunnisteryhmä on päivitetty.',

	'UPLOADING_FILES'				=> 'Siirrän tiedostoja palvelimelle',
	'UPLOADING_FILE_TO'				=> 'Siirrän tiedostoa ”%1$s” viestiin numero %2$d...',
	'UPLOAD_DENIED_FORUM'			=> 'Sinulla ei ole oikeutta lisätä liitetiedostoja alueelle ”%s”.',
	'UPLOAD_DIR'					=> 'Liitetiedostojen hakemisto',
	'UPLOAD_DIR_EXPLAIN'			=> 'Tallennuspolku liitetiedostoille. Huomaa, että jos vaihdat hakemistoa, kun liitetiedostoja on jo siirretty palvelimelle, tiedostot täytyy kopioida käsin uuteen sijaintiin.',
	'UPLOAD_ICON'					=> 'Liitetiedoston kuvake',
	'UPLOAD_NOT_DIR'				=> 'Määrittämäsi liitetiedostojen hakemisto ei näytä olevan hakemisto.',
	'UPLOAD_POST_NOT_EXIST'			=> 'Tiedostoa ”%1$s” ei voi siirtää viestiin numero %2$d, koska viestiä ei ole olemassa.',
));
