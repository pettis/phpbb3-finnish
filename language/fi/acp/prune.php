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

// User pruning
$lang = array_merge($lang, array(
	'ACP_PRUNE_USERS_EXPLAIN'	=> 'Täällä voit poistaa keskustelufoorumin käyttäjiä tai poistaa heidän käyttäjätunnustensa aktivoinnin. Käyttäjätunnuksia voi suodattaa monin eri tavoin, esimerkiksi viestien määrän tai viimeisimmän aktiivisuuden mukaan. Kriteerejä voi yhdistää, jolloin kohteena olevat käyttäjätunnukset rajautuvat tarkemmin. Voit esimerkiksi siivota käyttäjät, joilla on alle kymmenen viestiä ja jotka eivät ole myöskään olleet aktiivisia 2002-01-01 jälkeen. Käytä *-merkkiä jokerimerkkinä tekstikentissä. Voit myös ohittaa kriteerien valinnan kokonaan antamalla käyttäjät tekstikentässä yksitellen omille riveilleen. Ole tarkkana! Kun käyttäjä on poistettu, toimintoa ei voi perua.',

	'CRITERIA'				=> 'Kriteeri',

	'DEACTIVATE_DELETE'			=> 'Poista aktivointi tai poista käyttäjät',
	'DEACTIVATE_DELETE_EXPLAIN'	=> 'Valitse, haluatko poistaa tunnusten aktivoinnin vai poistaa käyttäjät kokonaan. Huomaa, että poistettua käyttäjää ei voi palauttaa!',
	'DELETE_USERS'				=> 'Poista',
	'DELETE_USER_POSTS'			=> 'Poista myös siivottujen käyttäjien viestit',
	'DELETE_USER_POSTS_EXPLAIN' => 'Tuhoaa poistettujen käyttäjien tekemät viestit. Tämä asetus ei vaikuta, mikäli käyttäjätunnusten aktivointi vain poistetaan.',

	'JOINED_EXPLAIN'			=> 'Anna päivämäärä <kbd>VVVV-KK-PP</kbd>-muodossa. Voit myös käyttää kumpaakin kenttää määritelläksesi aikavälin tai jättää toisen tyhjäksi määritelläksesi vain toisen aikarajan.',

	'LAST_ACTIVE_EXPLAIN'		=> 'Anna päivämäärä <kbd>VVVV-KK-PP</kbd>-muodossa. Anna <kbd>0000-00-00</kbd> siivotaksesi käyttäjät, jotka eivät ole koskaan kirjautuneet sisään. Silloin valintoja <em>Ennen</em> ja <em>Jälkeen</em> ei oteta huomioon.',

	'POSTS_ON_QUEUE'			=> 'Viestejä odottaa hyväksyntää',
	'PRUNE_USERS_GROUP_EXPLAIN'	=> 'Valitun ryhmän käyttäjien lukumäärän raja.',
	'PRUNE_USERS_GROUP_NONE'	=> 'Kaikki ryhmät',
	'PRUNE_USERS_LIST'				=> 'Siivottavat käyttäjät',
	'PRUNE_USERS_LIST_DELETE'		=> 'Valitsemiesi siivouskriteerien mukaisesti nämä käyttäjätunnukset poistetaan. Voit poistaa listasta yksittäisiä käyttäjiä poistamalla valinnan käyttäjätunnuksen vierestä.',
	'PRUNE_USERS_LIST_DEACTIVATE'	=> 'Valitsemiesi siivouskriteerien mukaisesti näiden käyttäjätunnusten aktivointi poistetaan. Voit poistaa listasta yksittäisiä käyttäjiä poistamalla valinnan käyttäjätunnuksen vierestä.',

	'SELECT_USERS_EXPLAIN'		=> 'Anna tähän tietyt käyttäjätunnukset. Niitä käytetään ensisijaisesti yllä olevien kriteerien sijaan. Perustajia ei voi siivota.',

	'USER_DEACTIVATE_SUCCESS'	=> 'Valittujen käyttäjätunnusten aktivointi on poistettu',
	'USER_DELETE_SUCCESS'		=> 'valitut käyttäjätunnukset on poistettu',
	'USER_PRUNE_FAILURE'		=> 'Antamillasi asetuksilla ei löytynyt käyttäjiä.',

	'WRONG_ACTIVE_JOINED_DATE'	=> 'Antamasi päivämäärä on väärin, sen täytyy olla <kbd>VVVV-KK-PP</kbd>-muodossa.',
));

// Forum Pruning
$lang = array_merge($lang, array(
	'ACP_PRUNE_FORUMS_EXPLAIN'	=> 'Tämä poistaa kaikki viestiketjut, joihin ei ole kirjoitettu tai joita ei ole katsottu valitsemasi päivien määrän aikana. Jos et anna numeroa, kaikki viestiketjut poistetaan. Oletuksena tämä ei poista viestiketjuja, joissa on käynnissä oleva äänestys, eikä kiinnitettyjä viestiketjuja tai tiedotteita.',

	'FORUM_PRUNE'		=> 'Keskustelualueen siivous',

	'NO_PRUNE'			=> 'Yhtäkään aluetta ei ole siivottu',

	'SELECTED_FORUM'	=> 'Valittu alue',
	'SELECTED_FORUMS'	=> 'Valitut alueet',

	'POSTS_PRUNED'					=> 'Siivotut viestit',
	'PRUNE_ANNOUNCEMENTS'			=> 'Siivoa tiedotteet',
	'PRUNE_FINISHED_POLLS'			=> 'Siivoa päättyneet äänestykset',
	'PRUNE_FINISHED_POLLS_EXPLAIN'	=> 'Poistaa viestiketjut joiden äänestys on päättynyt.',
	'PRUNE_FORUM_CONFIRM'			=> 'Haluatko varmasti siivota valitut keskustelualueet määrittämilläsi asetuksilla? Siivottuja viestejä ja viestiketjuja ei voi palauttaa.',
	'PRUNE_NOT_POSTED'				=> 'Päivää edellisen viestin jälkeen',
	'PRUNE_NOT_VIEWED'				=> 'Päivää edellisen katsonnan jälkeen',
	'PRUNE_OLD_POLLS'				=> 'Siivoa vanhat äänestykset',
	'PRUNE_OLD_POLLS_EXPLAIN'		=> 'Poistaa viestiketjut, joiden äänestyksiin ei ole annettu ääniä asettamasi viestin iän (päivinä) aikana.',
	'PRUNE_STICKY'					=> 'Siivoa kiinnitetyt viestiketjut',
	'PRUNE_SUCCESS'					=> 'Keskustelualueiden siivous on suoritettu',

	'TOPICS_PRUNED'		=> 'Siivotut viestiketjut',
));
