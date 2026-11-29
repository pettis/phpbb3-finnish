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
	'ALL_AVAILABLE'			=> 'Kaikki saatavilla olevat',
	'ALL_RESULTS'			=> 'Kaikki tulokset',

	'DISPLAY_RESULTS'		=> 'Näytä tulokset muodossa',

	'FOUND_SEARCH_MATCHES'		=> array(
		1	=> 'Haku löysi %d tuloksen',
		2	=> 'Haku löysi %d tulosta',
	),
	'FOUND_MORE_SEARCH_MATCHES'		=> array(
		1	=> 'Haku löysi yli %d tuloksen',
		2	=> 'Haku löysi yli %d tulosta',
	),

	'GLOBAL'				=> 'Yleistiedote',

	'IGNORED_TERMS'			=> 'Pois jätetyt',
	'IGNORED_TERMS_EXPLAIN'	=> 'Hausta jätettiin pois seuraavat sanat, koska ne ovat liian yleisiä: <strong>%s</strong>.',

	'JUMP_TO_POST'			=> 'Hyppää viestiin',

	'LOGIN_EXPLAIN_EGOSEARCH'	=> 'Keskustelufoorumi edellyttää, että olet rekisteröitynyt ja kirjautunut sisään nähdäksesi omat viestisi.',
	'LOGIN_EXPLAIN_UNREADSEARCH'=> 'Keskustelufoorumi edellyttää, että olet rekisteröitynyt ja kirjautunut sisään nähdäksesi lukemattomat viestisi.',
	'LOGIN_EXPLAIN_NEWPOSTS'	=> 'Keskustelufoorumi edellyttää, että olet rekisteröitynyt ja kirjautunut sisään nähdäksesi edellisen käyntisi jälkeen lähetetyt viestit.',

	'MAX_NUM_SEARCH_KEYWORDS_REFINE'	=> array(
		1	=> 'Annoit liian monta hakusanaa. Anna enintään %1$d sana.',
		2	=> 'Annoit liian monta hakusanaa. Anna enintään %1$d sanaa.',
	),

	'NO_KEYWORDS'			=> 'Anna vähintään yksi hakusana. Jokaisessa sanassa täytyy olla vähintään %s, eikä siinä saa olla enempää kuin %s jokerimerkkejä lukuun ottamatta.',
	'NO_RECENT_SEARCHES'	=> 'Hakuja ei ole suoritettu viime aikoina.',
	'NO_SEARCH'				=> 'Pahoittelut, mutta sinulla ei ole oikeuksia käyttää hakupalvelua.',
	'NO_SEARCH_RESULTS'		=> 'Sopivia osumia ei löytynyt.',
	'NO_SEARCH_LOAD'		=> 'Et voi käyttää hakua juuri nyt, koska palvelin on ylikuormitettu. Yritä myöhemmin uudelleen.',
	'NO_SEARCH_TIME'		=> array(
		1	=> 'Haku ei ole nyt mahdollinen, yritä uudestaan %d sekunnin kuluttua.',
		2	=> 'Haku ei ole nyt mahdollinen, yritä uudestaan %d sekunnin kuluttua.',
	),
	'NO_SEARCH_UNREADS'		=> 'Pahoittelut, mutta lukemattomien viestien haku on poistettu käytöstä tällä keskustelufoorumilla.',
	'WORD_IN_NO_POST'		=> 'Viestejä ei löytynyt, koska sanaa <strong>%s</strong> ei ole yhdessäkään viestissä.',
	'WORDS_IN_NO_POST'		=> 'Viestejä ei löytynyt, koska sanoja <strong>%s</strong> ei ole yhdessäkään viestissä.',

	'POST_CHARACTERS'		=> 'merkkiä',
	'PHRASE_SEARCH_DISABLED'	=> 'Tämä keskustelufoorumi ei tue hakua tarkalla lauseella.',

	'RECENT_SEARCHES'		=> 'Viimeisimmät haut',
	'RESULT_DAYS'			=> 'Rajaa tulokset ajalle',
	'RESULT_SORT'			=> 'Lajittele tulokset',
	'RETURN_FIRST'			=> 'Näytä viesteistä ensimmäiset',
	'RETURN_FIRST_EXPLAIN'	=> 'Valinta 0 näyttää koko viestin.',
	'GO_TO_SEARCH_ADV'	=> 'Siirry tarkennettuun hakuun',

	'SEARCHED_FOR'				=> 'Käytetyt hakusanat',
	'SEARCHED_TOPIC'			=> 'Haetut viestiketjut',
	'SEARCHED_QUERY'			=> 'Etsitty kysely',
	'SEARCH_ALL_TERMS'			=> 'Etsi kaikilla sanoilla tai käytä kirjoitettua hakua',
	'SEARCH_ANY_TERMS'			=> 'Etsi millä tahansa sanalla',
	'SEARCH_AUTHOR'				=> 'Etsi käyttäjätunnuksella',
	'SEARCH_AUTHOR_EXPLAIN'		=> 'Käytä *-merkkiä jokerimerkkinä osittaisiin hakuihin.',
	'SEARCH_FIRST_POST'			=> 'Vain viestiketjujen ensimmäiset viestit',
	'SEARCH_FORUMS'				=> 'Etsi alueilta',
	'SEARCH_FORUMS_EXPLAIN'		=> 'Valitse alue tai alueet, joista haluat etsiä. Sisäalueilta etsitään automaattisesti, ellet poista käytöstä alla olevaa asetusta ”Etsi sisäalueilta”.',
	'SEARCH_IN_RESULTS'			=> 'Etsi näistä tuloksista',
	'SEARCH_KEYWORDS_EXPLAIN'	=> 'Aseta <strong>+</strong>-merkki sellaisen sanan eteen, jonka on löydyttävä, ja <strong>-</strong>-merkki sellaisen sanan eteen, jota ei saa löytyä. Kirjoita haettavat sanat sulkuihin <strong>|</strong>-merkillä erotettuina, jos vain yhden sanoista on löydyttävä. Käytä *-merkkiä jokerimerkkinä osittaisiin hakuihin.',
	'SEARCH_MSG_ONLY'			=> 'Vain teksti',
	'SEARCH_OPTIONS'			=> 'Haun vaihtoehdot',
	'SEARCH_QUERY'				=> 'Hakulauseke',
	'SEARCH_SUBFORUMS'			=> 'Etsi sisäalueilta',
	'SEARCH_TITLE_MSG'			=> 'Viestien otsikot ja tekstit',
	'SEARCH_TITLE_ONLY'			=> 'Vain viestiketjujen otsikot',
	'SEARCH_WITHIN'				=> 'Hakukohde',
	'SORT_ASCENDING'			=> 'Nouseva',
	'SORT_AUTHOR'				=> 'Kirjoittaja',
	'SORT_DESCENDING'			=> 'Laskeva',
	'SORT_FORUM'				=> 'Alue',
	'SORT_POST_SUBJECT'			=> 'Viestin otsikko',
	'SORT_TIME'					=> 'Lähetysaika',
	'SPHINX_SEARCH_FAILED'		=> 'Haku epäonnistui: %s',
	'SPHINX_SEARCH_FAILED_LOG'	=> 'Haku epäonnistui, lisätietoja voit katsoa virhelokista.',

	'TOO_FEW_AUTHOR_CHARS'	=> array(
		1	=> 'Anna vähintään %d merkki kirjoittajan nimestä.',
		2	=> 'Anna vähintään %d merkkiä kirjoittajan nimestä.',
	),
));
