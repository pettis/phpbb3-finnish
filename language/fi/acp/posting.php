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

// BBCodes
// Note to translators: you can translate everything but what's between { and }
$lang = array_merge($lang, array(
	'ACP_BBCODES_EXPLAIN'		=> 'BBCode on erityinen HTML:n toteutus, joka antaa paremman hallinnan siihen, mitä ja miten näytetään. Tällä sivulla voit lisätä, muokata ja poistaa mukautettuja BBCodeja.',
	'ADD_BBCODE'				=> 'Lisää uusi BBCode',

	'BBCODE_DANGER'				=> 'BBCode, jota yrität lisätä, vaikuttaa turvattomalta. Jos BBCode käyttää {TEXT}-merkkiä arkaluonteisessa yhteydessä, kokeile rajoittavampaa tyyppiä. Jatka vain, jos ymmärrät riskit.',
	'BBCODE_DANGER_PROCEED'		=> 'Jatka', //'I understand the risk',

	'BBCODE_ADDED'				=> 'Uusi BBCode-tagi on lisätty.',
	'BBCODE_EDITED'				=> 'BBCode-tagia on muokattu.',
	'BBCODE_DELETED'			=> 'BBCode-tagia on poistettu.',
	'BBCODE_NOT_EXIST'			=> 'Valitsemaasi BBCodea ei ole olemassa.',
	'BBCODE_HELPLINE'			=> 'Apurivi',
	'BBCODE_HELPLINE_EXPLAIN'	=> 'Tässä kentässä on selitys, kun hiiri on BBCode-tagin päällä.',
	'BBCODE_HELPLINE_TEXT'		=> 'Apurivin teksti',
	'BBCODE_HELPLINE_TOO_LONG'	=> 'Antamasi apurivi on liian pitkä.',

	'BBCODE_INVALID_TAG_NAME'	=> 'Antamasi BBCode-tagin nimi on jo olemassa.',
	'BBCODE_INVALID'			=> 'Käyttämäsi BBCode-muotoilu on rakenteeltaan epäkelpo.',
	'BBCODE_INVALID_TEMPLATE'	=> 'Käyttämäsi BBCoden malline on virheellinen.',
	'BBCODE_TAG'				=> 'Tag',
	'BBCODE_TAG_TOO_LONG'		=> 'Tagille antamasi nimi on liian pitkä. Ole hyvä ja lyhennä sitä.',
	'BBCODE_TAG_DEF_TOO_LONG'	=> 'Antamasi tagin määrittely on liian pitkä. Lyhennä määrittelyä.',
	'BBCODE_USAGE'				=> 'BBCoden käyttö',
	'BBCODE_USAGE_EXAMPLE'		=> '[highlight={COLOR}]{TEXT}[/highlight]<br /><br />[font={SIMPLETEXT1}]{SIMPLETEXT2}[/font]',
	'BBCODE_USAGE_EXPLAIN'		=> 'Tässä määrittelet, kuinka BBCode otetaan käyttöön viesteissä. Vaihda jokainen muuttuja asiaankuuluvalla merkillä (%sKatso alhaalta%s).',

	'EXAMPLE'						=> 'Esimerkki:',
	'EXAMPLES'						=> 'Esimerkit:',

	'HTML_REPLACEMENT'				=> 'HTML:n korvaus',
	'HTML_REPLACEMENT_EXAMPLE'		=> '&lt;span style="background-color: {COLOR};"&gt;{TEXT}&lt;/span&gt;<br /><br />&lt;span style="font-family: {SIMPLETEXT1};"&gt;{SIMPLETEXT2}&lt;/span&gt;',
	'HTML_REPLACEMENT_EXPLAIN'		=> 'Täällä määrität oletusarvoisen HTML-korvauksen. Älä unohda laittaa yläpuolella käytettyjä merkkejä takaisin!',

	'TOKEN'					=> 'Merkki',
	'TOKENS'				=> 'Merkit',
	'TOKENS_EXPLAIN'		=> 'Merkit ovat paikkamerkkejä käyttäjän syötteelle. Syöte hyväksytään vain, jos se vastaa vastaavaa määrittelyä. Voit tarvittaessa numeroida ne lisäämällä numeron viimeiseksi merkiksi aaltosulkeiden sisään, esim. {TEXT1}, {TEXT2}.<br /><br />HTML-korvauksessa voit käyttää myös mitä tahansa language/-hakemiston kielitiedostoissa olevaa merkkijonoa tähän tapaan: {L_<em>&lt;STRINGNAME&gt;</em>}, missä <em>&lt;STRINGNAME&gt;</em> on sen käännetyn merkkijonon nimi, jonka haluat lisätä. Esimerkiksi {L_WROTE} näytetään muodossa ”kirjoitti” tai käyttäjän kielen mukaisena käännöksenä.<br /><br /><strong>Huomaa, että mukautetun BBCoden kanssa voi käyttää vain alapuolella lueteltuja merkkejä.</strong>',
	'TOKEN_DEFINITION'		=> 'Mikähän se voisi olla?',
	'TOO_MANY_BBCODES'		=> 'Et voi lisätä uutta BBCodea. Ole hyvä ja poista yksi tai useampi BBCode ja yritä uudelleen.',

	'tokens'	=>	array(
		'TEXT'			=> 'Mikä tahansa teksti, mukaan lukien vieraat kirjoitusmerkit, numerot jne.',
		'SIMPLETEXT'	=> 'Latinalaisten aakkosten merkit (A-Z), numerot, välilyönnit, pilkut, pisteet, miinus, plus, tavuviiva ja alaviiva',
		'INTTEXT'		=> 'Unicode-merkistö, numerot, välilyönnit, pilkut, pisteet, miinus, plus, yhdysmerkki, alaviiva ja välisteet.',
		'IDENTIFIER'	=> 'Latinalaisten aakkosten merkit (A-Z), numerot, tavuviiva ja alaviiva.',
		'NUMBER'		=> 'Mikä tahansa numerosarja',
		'EMAIL'			=> 'Kelvollinen sähköpostiosoite',
		'URL'			=> 'Kelvollinen URL, joka käyttää mitä tahansa protokollaa (http, ftp, jne. ei voi käyttää JavaScript-haavoittuvuuksiin). Mikäli muuta ei ole annettu, ”http://” on oletuksena.',
		'LOCAL_URL'		=> 'Paikallinen URL. URL tulee olla suhteessa viestiketjun sijaintiin ja siinä ei saa olla palvelimen nimeä tai protokollaa, koska linkkeihin lisätään automaattisesti ”%s”',
		'RELATIVE_URL'	=> 'Suhteellinen URL. Voit käyttää tätä täsmätäksesi osia URL:sta, mutta ole varovainen: Täysi URL on toimiva suhteellinen URL. Jos haluat käyttää suhteellisia URL:eja keskustelufoorumillasi, voit käyttää LOCAL_URL-muuttujaa.',
		'COLOR'			=> 'HTML-väri voi olla numeerisessa muodossa <samp>#FF1234</samp> tai <a href="http://www.w3.org/TR/CSS21/syndata.html#value-def-color">CSS-värin arvona</a>, kuten <samp>fuchsia</samp> tai <samp>InactiveBorder</samp>',
		'ALNUM'			=> 'Latinalaisten aakkosten merkit (A-Z) ja numerot.',
		'CHOICE'		=> 'Valinta määritellyistä arvoista, esim. <samp>{CHOICE=spades,hearts,diamonds,clubs}</samp>. Oletuksena arvoissa ei erotella isoja ja pieniä kirjaimia, mutta erottelun voi ottaa käyttöön <samp>caseSensitive</samp>-valinnalla: <samp>{CHOICE=Spades,Hearts,Diamonds,Clubs;caseSensitive}</samp>',
		'FLOAT'			=> 'Desimaaliluku, esim. <samp>0.5</samp>.',
		'HASHMAP'		=> 'Korvaa merkkijonot niiden vastineilla muodossa <samp>{HASHMAP=string1:replacement1,string2:replacement2}</samp>. Isot ja pienet kirjaimet erotellaan. Säilyttää oletuksena tuntemattomat arvot.',
		'INT'			=> 'Kokonaisluku, esim. <samp>2</samp>.',
		'IP'			=> 'Kelvollinen IPv4- tai IPv6-osoite.',
		'IPPORT'		=> 'Kelvollinen IPv4- tai IPv6-osoite porttinumeroineen.',
		'IPV4'			=> 'Kelvollinen IPv4-osoite.',
		'IPV6'			=> 'Kelvollinen IPv6-osoite.',
		'MAP'			=> 'Korvaa merkkijonot niiden vastineilla muodossa <samp>{MAP=string1:replacement1,string2:replacement2}</samp>. Isoja ja pieniä kirjaimia ei erotella. Säilyttää oletuksena tuntemattomat arvot.',
		'RANGE'			=> 'Hyväksyy annetulla välillä olevan kokonaisluvun, esim. <samp>{RANGE=-10,42}</samp>.',
		'REGEXP'		=> 'Tarkistaa arvon annettua säännöllistä lauseketta vasten, esim. <samp>{REGEXP=/^foo\w+bar$/}</samp>.',
		'TIMESTAMP'		=> 'Aikaleima, kuten <samp>1h30m10s</samp>, joka muunnetaan sekunneiksi. Hyväksyy myös luvun.',
		'UINT'			=> 'Etumerkitön kokonaisluku. Sama kuin <samp>{INT}</samp>, mutta hylkää arvot, jotka ovat pienempiä kuin 0.',
	),
));

// Smilies and topic icons
$lang = array_merge($lang, array(
	'ACP_ICONS_EXPLAIN'		=> 'Tällä sivulla voit lisätä, poistaa ja muokata kuvakkeita, joita käyttäjät voivat lisätä viestiketjuihinsa tai viesteihinsä. Nämä kuvakkeet näytetään yleensä viestiketjujen otsikoiden vieressä keskustelualueen listauksessa tai viestien otsikoiden vieressä viestiketjujen listauksissa. Voit myös asentaa ja luoda uusia kuvakepaketteja.',
	'ACP_SMILIES_EXPLAIN'	=> 'Hymiöt eli emootiot ovat yleensä pieniä, joskus animoituja kuvia, joilla ilmaistaan tunnetilaa. Tällä sivulla voit lisätä, poistaa ja muokata hymiöitä, joita käyttäjät voivat käyttää viesteissään ja yksityisviesteissään. Voit myös asentaa ja luoda uusia hymiöpaketteja.',
	'ADD_SMILIES'			=> 'Lisää useita hymiöitä',
	'ADD_SMILEY_CODE'		=> 'Lisää hymiökoodia',
	'ADD_ICONS'				=> 'Lisää useita kuvakkeita',
	'AFTER_ICONS'			=> 'Tämän jälkeen:%s',
	'AFTER_SMILIES'			=> 'Tämän jälkeen:%s',

	'CODE'						=> 'Koodi',
	'CURRENT_ICONS'				=> 'Olemassaolevat kuvakkeet',
	'CURRENT_ICONS_EXPLAIN'		=> 'Valitse mitä haluat tehdä jo asennettuna oleville kuvakkeille.',
	'CURRENT_SMILIES'			=> 'Olemassaolevat hymiöt',
	'CURRENT_SMILIES_EXPLAIN'	=> 'Valitse mitä haluat tehdä jo olemassaoleville hymiöille.',

	'DISPLAY_ON_POSTING'		=> 'Näytä viestin lähetys sivulla',
	'DISPLAY_POSTING'			=> 'Näytetään viestin lähetyssivulla',
	'DISPLAY_POSTING_NO'		=> 'Ei näytetä viestin lähetyssivulla',

	'EDIT_ICONS'				=> 'Muokkaa kuvakkeita',
	'EDIT_SMILIES'				=> 'Muokkaa hymiöitä',
	'EMOTION'					=> 'Tunne',
	'EXPORT_ICONS'				=> 'Luo kuvakepaketti',
	'EXPORT_ICONS_EXPLAIN'		=> '%sNapsauttamalla tätä linkkiä, käyttämiesi kuvakkeiden tiedot pakataan <samp>icons.pak</samp>-tiedostoon, jonka avulla voit luoda latauksen jälkeen <samp>.zip</samp>- tai <samp>.tgz</samp>-tiedoston, jossa on kaikki kuvakkeesi ja tämä <samp>icons.pak</samp>-konfigurointitiedosto%s.',
	'EXPORT_SMILIES'			=> 'Luo hymiöpaketti',
	'EXPORT_SMILIES_EXPLAIN'	=> '%sNapsauttamalla tätä linkkiä, käyttämiesi hymiöiden tiedot pakataan <samp>smilies.pak</samp>-tiedostoon, jonka avulla voit luoda latauksen jälkeen <samp>.zip</samp>- tai <samp>.tgz</samp>-tiedoston, jossa on kaikki hymiösi ja tämä <samp>smilies.pak</samp>-konfigurointitiedosto%s.',

	'FIRST'			=> 'Ensimmäinen',

	'ICONS_ADD'				=> 'Lisää uusi kuvake',
	'ICONS_ADDED'			=> array(
		0	=> 'Kuvakkeita ei lisätty.',
		1	=> 'Kuvake on lisätty onnistuneesti.',
		2	=> 'Kuvakkeet on lisätty onnistuneesti.',
	),
	'ICONS_CONFIG'			=> 'Kuvakkeen asetukset',
	'ICONS_DELETED'			=> 'Kuvake on poistettu.',
	'ICONS_EDIT'			=> 'Muokkaa kuvaketta.',
	'ICONS_EDITED'			=> array(
		0	=> 'Kuvakkeita ei päivitetty.',
		1	=> 'Kuvake on päivitetty.',
		2	=> 'Kuvakkeet on päivitetty.',
	),
	'ICONS_HEIGHT'			=> 'Kuvakkeen korkeus',
	'ICONS_IMAGE'			=> 'Kuvakkeen kuva',
	'ICONS_IMPORTED'		=> 'Kuvakepaketti on asennettu.',
	'ICONS_IMPORT_SUCCESS'	=> 'Kuvakepaketin tuonti onnistui.',
	'ICONS_LOCATION'		=> 'Kuvakkeen sijainti',
	'ICONS_NOT_DISPLAYED'	=> 'Näitä kuvakkeita ei näytetä viestin kirjoitussivulla',
	'ICONS_ORDER'			=> 'Kuvakkeiden järjestys',
	'ICONS_URL'				=> 'Kuvakkeen tiedosto',
	'ICONS_WIDTH'			=> 'Kuvakkeen leveys',
	'IMPORT_ICONS'			=> 'Asenna kuvakepaketti',
	'IMPORT_SMILIES'		=> 'Asenna hymiöpaketti',

	'KEEP_ALL'			=> 'Säilytä kaikki',

	'MASS_ADD_SMILIES'	=> 'Lisää useita hymiöitä',

	'NO_ICONS_ADD'		=> 'Kuvakkeita ei ole saatavilla lisättäväksi.',
	'NO_ICONS_EDIT'		=> 'Kuvakkeita ei ole saatavilla muokkausta varten.',
	'NO_ICONS_EXPORT'	=> 'Sinulla ei ole kuvakkeita, joista voisi luoda paketin.',
	'NO_ICONS_PAK'		=> 'Kuvakepaketteja ei löytynyt.',
	'NO_SMILIES_ADD'	=> 'Hymiöitä ei ole saatavilla lisättäväksi.',
	'NO_SMILIES_EDIT'	=> 'Hymiöitä ei ole saatavilla muokkausta varten.',
	'NO_SMILIES_EXPORT'	=> 'Sinulla ei ole hymiöitä, joista voisi luoda paketin.',
	'NO_SMILIES_PAK'	=> 'Hymiöpaketteja ei löytynyt.',

	'PAK_FILE_NOT_READABLE'		=> '<samp>.pak</samp>-tiedoston lukeminen epäonnistui.',

	'REPLACE_MATCHES'	=> 'Korvaa vastaavuudet',

	'SELECT_PACKAGE'			=> 'Valitse pakettitiedosto',
	'SMILIES_ADD'				=> 'Lisää uusi hymiö',
	'SMILIES_ADDED'				=> array(
		0	=> 'Hymiöitä ei lisätty.',
		1	=> 'Hymiö on lisätty.',
		2	=> 'Hymiötä on lisätty.',
	),
	'SMILIES_CODE'				=> 'Hymiön koodi',
	'SMILIES_CONFIG'			=> 'Hymiön asetukset',
	'SMILIES_DELETED'			=> 'Hymiö on poistettu.',
	'SMILIES_EDIT'				=> 'Muokkaa hymiötä',
	'SMILIE_NO_CODE'			=> 'Hymiötä ”%s” ei kelpuutettu, koska sille ei ollut koodia.',
	'SMILIE_NO_EMOTION'			=> 'Hymiötä ”%s” ei kelpuutettu, koska sille ei ollut tunnetilaa.',
	'SMILIE_NO_FILE'			=> 'Hymiötä ”%s” ei kelpuutettu, koska tiedostoa ei ole olemassa.',
	'SMILIES_EDITED'			=> array(
		0	=> 'Hymiöitä ei päivitetty.',
		1	=> 'Hymiö on päivitetty.',
		2	=> 'Hymiötä on päivitetty.',
	),
	'SMILIES_EMOTION'			=> 'Tunnetila',
	'SMILIES_HEIGHT'			=> 'Hymiön korkeus',
	'SMILIES_IMAGE'				=> 'Hymiön kuva',
	'SMILIES_IMPORTED'			=> 'Hymiöpaketti on asennettu.',
	'SMILIES_IMPORT_SUCCESS'	=> 'Hymiöpaketti on tuotu.',
	'SMILIES_LOCATION'			=> 'Hymiön sijainti',
	'SMILIES_NOT_DISPLAYED'		=> 'Näitä hymiöitä ei näytetä viestin kirjoitussivulla',
	'SMILIES_ORDER'				=> 'Hymiöiden järjestys',
	'SMILIES_URL'				=> 'Hymiöiden tiedosto',
	'SMILIES_WIDTH'				=> 'Hymiön leveys',

	'TOO_MANY_SMILIES'			=> array(
		1	=> 'Hymiöiden enimmäismäärä %d saavutettu.',
		2	=> 'Hymiöiden enimmäismäärä %d saavutettu.',
	),

	'WRONG_PAK_TYPE'	=> 'Antamassasi paketissa ei ole kelvollista dataa.',
));

// Word censors
$lang = array_merge($lang, array(
	'ACP_WORDS_EXPLAIN'		=> 'Tässä hallintapaneelissa voit lisätä, muokata ja poistaa sanoja, jotka sensuroidaan automaattisesti keskustelufoorumillasi. Käyttäjät voivat silti rekisteröityä käyttäjätunnuksilla, jotka sisältävät näitä sanoja. Sanakentässä voi käyttää jokerimerkkejä (*), esimerkiksi *test* täsmää sanaan detestable, test* sanaan testing ja *test sanaan detest.',
	'ADD_WORD'				=> 'Lisää uusi sana',

	'EDIT_WORD'		=> 'Muokkaa sanasensuuria',
	'ENTER_WORD'	=> 'Sinun täytyy antaa sana ja sen korvaava sana.',

	'NO_WORD'	=> 'Et ole valinnut sanaa muokattavaksi.',

	'REPLACEMENT'	=> 'Korvaus',

	'UPDATE_WORD'	=> 'Päivitä sanasensuuri',

	'WORD'				=> 'Sana',
	'WORD_ADDED'		=> 'Sanasensuuri on lisätty.',
	'WORD_REMOVED'		=> 'Valitsemasi sanasensuuri on poistettu.',
	'WORD_UPDATED'		=> 'Valitsemasi sanasensuuri on päivitetty.',
));

// Ranks
$lang = array_merge($lang, array(
	'ACP_RANKS_EXPLAIN'		=> 'Tällä lomakkeella voit lisätä, muokata, katsoa ja poistaa arvonimiä. Voit myös luoda erityisiä arvonimiä, joita voit antaa käyttäjille käyttäjien hallinnassa.',
	'ADD_RANK'				=> 'Lisää uusi arvonimi',

	'MUST_SELECT_RANK'		=> 'Valitse arvonimi.',

	'NO_ASSIGNED_RANK'		=> 'Arvonimeä ei ole annettu.',
	'NO_RANK_TITLE'			=> 'Et ole antanut arvonimelle otsikkoa.',
	'NO_UPDATE_RANKS'		=> 'Arvonimen poisto onnistui, mutta käyttäjiä, joilla tämä oli käytössä, ei ole päivitetty. Näiden käyttäjien arvonimi täytyy muuttaa manuaalisesti.',

	'RANK_ADDED'			=> 'Arvonimi on lisätty.',
	'RANK_IMAGE'			=> 'Arvonimen kuvake',
	'RANK_IMAGE_EXPLAIN'	=> 'Anna pieni kuvake arvonimelle. Kuvan polku on suhteessa phpBB:n juurihakemistoon.',
	'RANK_IMAGE_IN_USE'		=> '(Käytössä)',
	'RANK_MINIMUM'			=> 'Vähimmäismäärä viestejä',
	'RANK_REMOVED'			=> 'Arvonimi on poistettu.',
	'RANK_SPECIAL'			=> 'Aseta erityiseksi arvonimeksi',
	'RANK_TITLE'			=> 'Arvonimen otsikko',
	'RANK_UPDATED'			=> 'Arvonimi on päivitetty.',
));

// Disallow Usernames
$lang = array_merge($lang, array(
	'ACP_DISALLOW_EXPLAIN'	=> 'Täällä voit määritellä käyttäjätunnuksia, joiden käyttö ei ole sallittu. Kielletyissä käyttäjätunnuksissa voi käyttää myös jokerimerkkiä *.',
	'ADD_DISALLOW_EXPLAIN'	=> 'Voit kieltää käyttäjätunnuksen käyttämällä jokerimerkkiä * vastaamaan mitä tahansa merkkiä.',
	'ADD_DISALLOW_TITLE'	=> 'Lisää kielletty käyttäjätunnus',

	'DELETE_DISALLOW_EXPLAIN'	=> 'Voit poistaa kielletyn käyttäjätunnuksen valitsemalla sen tästä listasta ja napsauttamalla Lähetä-painiketta.',
	'DELETE_DISALLOW_TITLE'		=> 'Poista kielletty käyttäjätunnus',
	'DISALLOWED_ALREADY'		=> 'Antamasi nimi on jo kielletty.',
	'DISALLOWED_DELETED'		=> 'Kielletty käyttäjätunnus on poistettu.',
	'DISALLOW_SUCCESSFUL'		=> 'Kielletty käyttäjätunnus on lisätty.',

	'NO_DISALLOWED'				=> 'Ei kiellettyjä käyttäjätunnuksia',
	'NO_USERNAME_SPECIFIED'		=> 'Et ole antanut käyttäjätunnusta muokattavaksi.',
));

// Reasons
$lang = array_merge($lang, array(
	'ACP_REASONS_EXPLAIN'	=> 'Täällä voit hallita syitä, joita käytetään raporteissa ja hylkäysviesteissä, kun hylkäät viestejä. Yhtä oletussyytä (merkitty *-merkillä) et voi poistaa. Sitä käytetään yleensä mukautetuissa viesteissä, jos mikään muu syy ei sovi.',
	'ADD_NEW_REASON'		=> 'Lisää uusi syy',
	'AVAILABLE_TITLES'		=> 'Saatavilla olevat lokalisoidut syiden otsikot',

	'IS_NOT_TRANSLATED'			=> 'Tätä syytä <strong>ei</strong> ole lokalisoitu.',
	'IS_NOT_TRANSLATED_EXPLAIN'	=> 'Tätä syytä <strong>ei</strong> ole lokalisoitu. Jos haluat antaa lokalisoidun muodon, määritä oikea avain kielitiedostojen raporttien syiden osiosta.',
	'IS_TRANSLATED'				=> 'Tämä syy on lokalisoitu.',
	'IS_TRANSLATED_EXPLAIN'		=> 'Tämä syy on lokalisoitu. Jos tässä antamasi otsikko on määritelty kielitiedostojen raporttien syiden osiossa, käytetään otsikon ja kuvauksen lokalisoitua muotoa.',

	'NO_REASON'					=> 'Syytä ei löytynyt.',
	'NO_REASON_INFO'			=> 'Sinun täytyy antaa otsikko ja kuvaus tälle syylle.',
	'NO_REMOVE_DEFAULT_REASON'	=> 'Et voi poistaa tätä oletus syytä ”Muu”.',

	'REASON_ADD'				=> 'Lisää raportin/hylkäyksen syy',
	'REASON_ADDED'				=> 'Raportin ja hylkäyksen syy on lisätty.',
	'REASON_ALREADY_EXIST'		=> 'Tämänniminen syy on jo olemassa. Anna syylle toinen otsikko.',
	'REASON_DESCRIPTION'		=> 'Syyn kuvaus',
	'REASON_DESC_TRANSLATED'	=> 'Näytettävän syyn kuvaus',
	'REASON_EDIT'				=> 'Muokkaa raportin/hylkäyksen syytä',
	'REASON_EDIT_EXPLAIN'		=> 'Täällä voit lisätä tai muokata syitä. Mikäli tästä syystä on olemassa lokalisoitu versio, sitä käytetään tämän tilalla.',
	'REASON_REMOVED'			=> 'Raportin ja hylkäyksen syy on poistettu.',
	'REASON_TITLE'				=> 'Syyn otsikko',
	'REASON_TITLE_TRANSLATED'	=> 'Näkyvissä oleva otsikko syylle',
	'REASON_UPDATED'			=> 'Raportin ja hylkäyksen syy on päivitetty.',

	'USED_IN_REPORTS'		=> 'Käytetty raporteissa',
));
