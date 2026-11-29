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
	'ACP_SEARCH_INDEX_EXPLAIN'				=> 'Täällä voit hallita hakukoneen hakuindeksejä. Koska normaalisti käytät vain yhtä hakukonetta, kannattaa poistaa kaikki hakuindeksit, joita et käytä. Joidenkin hakuasetusten (esim. merkkien vähimmäis- tai enimmäismäärän) muuttamisen jälkeen hakuindeksi kannattaa ehkä luoda uudelleen, jotta se huomioi muutokset.',
	'ACP_SEARCH_SETTINGS_EXPLAIN'			=> 'Täällä voit määrittää, mitä hakukonetta käytetään viestien indeksointiin ja hakujen suorittamiseen. Voit määrittää erilaisia asetuksia, jotka vaikuttavat siihen, kuinka paljon näihin toimintoihin kuluu laskentatehoa. Osa asetuksista on yhteisiä kaikille hakukoneille.',

	'COMMON_WORD_THRESHOLD'					=> 'Yleisen sanan raja',
	'COMMON_WORD_THRESHOLD_EXPLAIN'			=> 'Sanat, jotka esiintyvät suuremmassa prosenttiosuudessa kaikista viesteistä, katsotaan yleisiksi. Yleiset sanat jätetään huomiotta hauissa. Aseta nolla poistaaksesi toiminnon käytöstä. Tämä tulee voimaan vain, jos viestejä on yli 100. Jos haluat, että tällä hetkellä yleisiksi katsotut sanat arvioidaan uudelleen, sinun täytyy luoda hakuindeksi uudelleen.',
	'CONFIRM_SEARCH_BACKEND'				=> 'Haluatko varmasti siirtyä käyttämään toista hakukonetta? Jos vaihdat, sinun täytyy luoda hakuindeksi uudelle hakukoneelle. Voit poistaa vanhan hakukoneen hakuindeksin vapauttaaksesi järjestelmän resursseja, jos et aio sitä enää käyttää.',
	'CONTINUE_DELETING_INDEX'				=> 'Jatka edellistä hakuindeksin poistoa',
	'CONTINUE_DELETING_INDEX_EXPLAIN'		=> 'Hakuindeksin poisto on aloitettu. Päästäksesi hakuindeksin sivulle sinun täytyy suorittaa se loppuun tai peruuttaa se.',
	'CONTINUE_INDEXING'						=> 'Jatka edellistä indeksointia',
	'CONTINUE_INDEXING_EXPLAIN'				=> 'Indeksointi on aloitettu. Päästäksesi hakuindeksin sivulle sinun täytyy suorittaa se loppuun tai peruuttaa se.',
	'CREATE_INDEX'							=> 'Luo hakuindeksi',

	'DEFAULT_SEARCH_RETURN_CHARS'			=> 'Palautettujen merkkien oletuslukumäärä',
	'DEFAULT_SEARCH_RETURN_CHARS_EXPLAIN'	=> 'Haun yhteydessä palautettavien merkkien oletusmäärä. Arvo 0 palauttaa koko viestin.',
	'DELETE_INDEX'							=> 'Poista hakuindeksi',
	'DELETING_INDEX_IN_PROGRESS'			=> 'Hakuindeksin poisto on käynnissä…',
	'DELETING_INDEX_IN_PROGRESS_EXPLAIN'	=> 'Hakukone siivoaa parhaillaan hakuindeksiään. Tähän voi mennä muutama minuutti.',

	'FULLTEXT_MYSQL_INCOMPATIBLE_DATABASE'	=> 'MySQL fulltext -hakukonetta voidaan käyttää vain MySQL:n version 4 ja sitä uudempien versioiden kanssa.',
	'FULLTEXT_MYSQL_NOT_SUPPORTED'			=> 'MySQL fulltext -hakuindeksejä voidaan käyttää vain MyISAM- tai InnoDB-tauluissa. InnoDB-taulujen fulltext-hakuindeksejä varten tarvitaan MySQL 5.6.8 tai uudempi.',
	'FULLTEXT_MYSQL_TOTAL_POSTS'			=> 'Hakuindeksissä olevien viestien kokonaismäärä',
	'FULLTEXT_MYSQL_MIN_SEARCH_CHARS_EXPLAIN'	=> 'Sanat, joissa on vähintään näin monta merkkiä, lisätään hakuindeksiin. Sinä tai palveluntarjoajasi voitte muuttaa tätä asetusta vain muuttamalla MySQL-asetuksia.',
	'FULLTEXT_MYSQL_MAX_SEARCH_CHARS_EXPLAIN'	=> 'Sanat, joissa on enintään näin monta merkkiä, lisätään hakuindeksiin. Sinä tai palveluntarjoajasi voitte muuttaa tätä asetusta vain muuttamalla MySQL-asetuksia.',

	'FULLTEXT_POSTGRES_INCOMPATIBLE_DATABASE'	=> 'PostgreSQL fulltext -hakukonetta voidaan käyttää vain PostgreSQL:n kanssa.',
	'FULLTEXT_POSTGRES_TOTAL_POSTS'			=> 'Hakuindeksissä olevien viestien kokonaismäärä',
	'FULLTEXT_POSTGRES_VERSION_CHECK'		=> 'PostgreSQL-versio',
	'FULLTEXT_POSTGRES_TS_NAME'				=> 'Tekstihaun määritysprofiili:',
	'FULLTEXT_POSTGRES_MIN_WORD_LEN'			=> 'Avainsanan vähimmäispituus',
	'FULLTEXT_POSTGRES_MAX_WORD_LEN'			=> 'Avainsanan enimmäispituus',
	'FULLTEXT_POSTGRES_VERSION_CHECK_EXPLAIN'		=> 'Tämä hakukone vaatii PostgreSQL:n version 8.3 tai uudemman.',
	'FULLTEXT_POSTGRES_TS_NAME_EXPLAIN'				=> 'Tekstihaun määritysprofiili, jonka avulla määritetään jäsennin ja sanasto.',
	'FULLTEXT_POSTGRES_MIN_WORD_LEN_EXPLAIN'			=> 'Sanat, joissa on vähintään näin monta merkkiä, otetaan mukaan tietokantakyselyyn.',
	'FULLTEXT_POSTGRES_MAX_WORD_LEN_EXPLAIN'			=> 'Sanat, joissa on enintään näin monta merkkiä, otetaan mukaan tietokantakyselyyn.',

	'FULLTEXT_SPHINX_CONFIGURE'				=> 'Anna seuraavat tiedot Sphinx-asetustiedoston luomista varten',
	'FULLTEXT_SPHINX_DATA_PATH'				=> 'Datahakemiston polku',
	'FULLTEXT_SPHINX_DATA_PATH_EXPLAIN'		=> 'Hakemisto, johon hakuindeksit ja lokitiedostot tallennetaan. Luo tämä hakemisto verkosta käytettävien hakemistojen ulkopuolelle (hakemistopolun lopussa tulisi olla kauttaviiva).',
	'FULLTEXT_SPHINX_DELTA_POSTS'			=> 'Viestien lukumäärä toistuvasti päivitettävässä delta-hakuindeksissä',
	'FULLTEXT_SPHINX_HOST'					=> 'Sphinx-hakupalvelun isäntä',
	'FULLTEXT_SPHINX_HOST_EXPLAIN'			=> 'Isäntä, jolla Sphinx-hakupalvelu (searchd) kuuntelee. Jätä tyhjäksi, jos haluat käyttää oletusta localhost',
	'FULLTEXT_SPHINX_INDEXER_MEM_LIMIT'		=> 'Indeksoijan muistiraja',
	'FULLTEXT_SPHINX_INDEXER_MEM_LIMIT_EXPLAIN'	=> 'Tämän luvun tulisi aina olla pienempi kuin koneellasi käytettävissä oleva RAM-muisti. Jos kohtaat ajoittaisia suorituskykyongelmia, syynä voi olla se, että indeksoija kuluttaa liikaa resursseja. Indeksoijalle käytettävissä olevan muistin määrän pienentäminen saattaa auttaa.',
	'FULLTEXT_SPHINX_MAIN_POSTS'			=> 'Viestien lukumäärä päähakuindeksissä',
	'FULLTEXT_SPHINX_PORT'					=> 'Sphinx-hakupalvelun portti',
	'FULLTEXT_SPHINX_PORT_EXPLAIN'			=> 'Portti, jolla Sphinx-hakupalvelu (searchd) kuuntelee. Jätä tyhjäksi, jos haluat käyttää Sphinxin API:n oletusporttia 9312',
	'FULLTEXT_SPHINX_WRONG_DATABASE'		=> 'phpBB:n Sphinx-haku tukee vain MySQL:ää ja PostgreSQL:ää.',
	'FULLTEXT_SPHINX_CONFIG_FILE'			=> 'Sphinx-asetustiedosto',
	'FULLTEXT_SPHINX_CONFIG_FILE_EXPLAIN'	=> 'Sphinx-asetustiedoston luotu sisältö. Tämä sisältö täytyy liittää sphinx.conf-tiedostoon, jota Sphinx-hakupalvelu käyttää. Korvaa paikkamerkit [dbuser] ja [dbpassword] tietokantasi käyttäjätunnuksella ja salasanalla.',
	'FULLTEXT_SPHINX_NO_CONFIG_DATA'		=> 'Sphinxin datahakemiston polkua ei ole määritetty. Määritä polku ja lähetä lomake luodaksesi asetustiedoston.',

	'GENERAL_SEARCH_SETTINGS'				=> 'Yleiset hakuasetukset',
	'GO_TO_SEARCH_INDEX'					=> 'Siirry hakuindeksin sivulle',

	'INDEX_STATS'							=> 'Hakuindeksin tilastot',
	'INDEXING_IN_PROGRESS'					=> 'Indeksoidaan…',
	'INDEXING_IN_PROGRESS_EXPLAIN'			=> 'Hakukone indeksoi parhaillaan kaikkia keskustelufoorumin viestejä. Tämä saattaa kestää muutamasta minuutista muutamaan tuntiin keskustelufoorumisi koosta riippuen.',

	'LIMIT_SEARCH_LOAD'						=> 'Hakusivun kuormituksen rajoitus',
	'LIMIT_SEARCH_LOAD_EXPLAIN'				=> 'Jos järjestelmän yhden minuutin kuormitus ylittää tämän arvon, hakusivu menee pois käytöstä. 1.0 vastaa noin 100 %:n käyttöä yhdellä suorittimella. Tämä toimii vain UNIX-pohjaisilla palvelimilla.',

	'MAX_SEARCH_CHARS'						=> 'Hakuindeksiin lisättävien sanojen enimmäispituus',
	'MAX_SEARCH_CHARS_EXPLAIN'				=> 'Sanat, joissa ei ole tätä enempää merkkejä, lisätään hakuindeksiin.',
	'MAX_NUM_SEARCH_KEYWORDS'				=> 'Avainsanojen enimmäismäärä',
	'MAX_NUM_SEARCH_KEYWORDS_EXPLAIN'		=> 'Haettavien sanojen enimmäismäärä. Nolla poistaa rajoituksen käytöstä.',
	'MIN_SEARCH_CHARS'						=> 'Hakuindeksiin lisättävien sanojen vähimmäispituus',
	'MIN_SEARCH_CHARS_EXPLAIN'				=> 'Sanat, joissa on vähintään näin monta merkkiä, lisätään hakuindeksiin.',
	'MIN_SEARCH_AUTHOR_CHARS'				=> 'Kirjoittajan nimen merkkien vähimmäismäärä',
	'MIN_SEARCH_AUTHOR_CHARS_EXPLAIN'		=> 'Käyttäjien täytyy antaa vähintään näin monta merkkiä nimestä etsiessään kirjoittajaa jokerimerkillä. Jos kirjoittajan käyttäjätunnus on tätä lukua lyhyempi, voit silti etsiä kirjoittajan viestit antamalla koko käyttäjätunnuksen.',

	'PROGRESS_BAR'							=> 'Edistyminen',

	'SEARCH_GUEST_INTERVAL'					=> 'Vierailijoiden hakujen aikaväli',
	'SEARCH_GUEST_INTERVAL_EXPLAIN'			=> 'Sekuntien määrä, jonka vierailijoiden on odotettava hakujen välillä. Jos yksi vierailija etsii, kaikkien muiden on odotettava, kunnes aikaväli on kulunut.',
	'SEARCH_INDEX_CREATE_REDIRECT'			=> array(
		2	=> 'Kaikki viestit id-arvoon %2$d asti on nyt indeksoitu, joista %1$d viestiä oli mukana tässä vaiheessa.',
	),
	'SEARCH_INDEX_CREATE_REDIRECT_RATE'		=> array(
		2	=> 'Tämänhetkinen indeksointinopeus on noin %1$.1f viestiä sekunnissa.',
	),
	'SEARCH_INDEX_DELETE_REDIRECT'			=> array(
		2	=> 'Kaikki viestit id-arvoon %2$d asti on poistettu hakuindeksistä, joista %1$d viestiä oli mukana tässä vaiheessa.',
	),
	'SEARCH_INDEX_DELETE_REDIRECT_RATE'		=> array(
		2	=> 'Tämänhetkinen poistotahti on noin %1$.1f viestiä sekunnissa.',
	),
	'SEARCH_INDEX_CREATED'					=> 'Kaikki keskustelufoorumin tietokannan viestit indeksoitiin onnistuneesti.',
	'SEARCH_INDEX_PROGRESS'					=> 'Valmiina: %1$d | Jäljellä: %2$d | Yhteensä: %3$d',
	'SEARCH_INDEX_REMOVED'					=> 'Tämän hakukoneen hakuindeksi on poistettu.',
	'SEARCH_INTERVAL'						=> 'Käyttäjien hakujen aikaväli',
	'SEARCH_INTERVAL_EXPLAIN'				=> 'Kuinka monta sekuntia käyttäjän on odotettava hakujensa välillä. Tämä raja on käyttäjäkohtainen.',
	'SEARCH_STORE_RESULTS'					=> 'Hakutulosten pitäminen välimuistissa',
	'SEARCH_STORE_RESULTS_EXPLAIN'			=> 'Välimuistissa olevat hakutulokset vanhenevat tämän ajan jälkeen (sekunteina). Aseta nolla, jos haluat poistaa haun välimuistin käytöstä.',
	'SEARCH_TYPE'							=> 'Hakukone',
	'SEARCH_TYPE_EXPLAIN'					=> 'phpBB:ssä voit valita hakukoneen, jolla viestien sisällöstä etsitään tekstiä. Oletuksena käytetään phpBB:n omaa fulltext-hakua.',
	'SWITCHED_SEARCH_BACKEND'				=> 'Olet vaihtanut hakukonetta. Jotta voit käyttää uutta hakukonetta, varmista, että valitsemallesi hakukoneelle on luotu hakuindeksi.',

	'TOTAL_WORDS'							=> 'Hakuindeksissä olevien sanojen määrä',
	'TOTAL_MATCHES'							=> 'Hakuindeksissä olevien sanojen ja viestien välisten suhteiden määrä',

	'YES_SEARCH'							=> 'Ota hakutoiminto käyttöön',
	'YES_SEARCH_EXPLAIN'					=> 'Ottaa käyttäjille näkyvän hakutoiminnon käyttöön, mukaan lukien jäsenhaun.',
	'YES_SEARCH_UPDATE'						=> 'Ota fulltext-päivitykset käyttöön',
	'YES_SEARCH_UPDATE_EXPLAIN'				=> 'Fulltext-hakuindeksien päivitys viestejä lähetettäessä. Tämä asetus ohitetaan, jos hakutoiminto ei ole käytössä.',
));
