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
	'CAPTCHA_QA'				=> 'Q&amp;A',
	'CONFIRM_QUESTION_EXPLAIN'	=> 'Tämän kysymyksen avulla estetään roskapostibottien suorittama lomakkeiden automaattinen lähettäminen.',
	'CONFIRM_QUESTION_WRONG'	=> 'Olet antanut epäkelvon vastauksen kysymykseen.',
	'CONFIRM_QUESTION_MISSING'	=> 'Roskapostieston kysymyksiä ei voitu hakea. Ota yhteyttä keskustelufoorumin ylläpitäjään.',

	'QUESTION_ANSWERS'			=> 'Vastaukset',
	'ANSWERS_EXPLAIN'			=> 'Kirjoita kysymyksen oikeat vastaukset, yksi kullekin riville.',
	'CONFIRM_QUESTION'			=> 'Kysymys',

	'ANSWER'					=> 'Vastaus',
	'EDIT_QUESTION'				=> 'Muokkaa kysymystä',
	'QUESTIONS'					=> 'Kysymykset',
	'QUESTIONS_EXPLAIN'			=> 'Jokaisen lomakkeen lähetyksen yhteydessä, jossa olet ottanut Q&amp;A-liitännäisen käyttöön, käyttäjältä kysytään yksi tässä määritetyistä kysymyksistä. Liitännäisen käyttö edellyttää, että vähintään yksi kysymys on määritetty oletuskielellä. Kysymysten tulisi olla kohdeyleisöllesi helppoja, mutta liian vaikeita botille, joka osaa tehdä Google™-haun. Yksi kunnollinen kysymys riittää. Jos alat saada roskapostirekisteröitymisiä, kysymys tulisi vaihtaa. Ota tarkka vastaus käyttöön, jos kysymyksesi vastaus riippuu isoista ja pienistä kirjaimista, välimerkeistä tai välilyönneistä.',
	'QUESTION_DELETED'			=> 'Kysymys poistettu',
	'QUESTION_LANG'				=> 'Kieli',
	'QUESTION_LANG_EXPLAIN'		=> 'Kieli, jolla tämä kysymys ja sen vastaukset on kirjoitettu.',
	'QUESTION_STRICT'			=> 'Tarkka vastaus',
	'QUESTION_STRICT_EXPLAIN'	=> 'Mikäli tämä on käytössä, vaaditaan merkkien täsmääminen täydellisesti (välilyönnit ja kirjainkoko mukaan lukien).',

	'QUESTION_TEXT'				=> 'Kysymys',
	'QUESTION_TEXT_EXPLAIN'		=> 'Käyttäjälle näytettävä kysymys.',

	'QA_ERROR_MSG'				=> 'Ole hyvä ja täytä kaikki kentät ja anna ainakin yksi oikea vastaus.',
	'QA_LAST_QUESTION'			=> 'Et voi poistaa kaikkia kysymyksiä tämän liitännäisen ollessa edelleen käytössä.',
));
