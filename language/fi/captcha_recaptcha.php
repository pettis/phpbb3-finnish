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
	$lang = [];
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

$lang = array_merge($lang, [
	// Find the language/country code on https://developers.google.com/recaptcha/docs/language
	// If no code exists for your language you can use "en" or leave the string empty
	'RECAPTCHA_LANG'				=> 'fi',

	'CAPTCHA_RECAPTCHA'				=> 'reCaptcha v2',
	'CAPTCHA_RECAPTCHA_V3'			=> 'reCaptcha v3',

	'RECAPTCHA_INCORRECT'				=> 'Antamasi ratkaisu oli väärä',
	'RECAPTCHA_NOSCRIPT'				=> 'Ota JavaScript käyttöön selaimessasi, jotta varmistushaaste voidaan näyttää.',
	'RECAPTCHA_NOT_AVAILABLE'			=> 'Jotta voit käyttää reCaptchaa, sinun täytyy luoda tili osoitteessa <a href="https://www.google.com/recaptcha">www.google.com/recaptcha</a>.',
	'RECAPTCHA_INVISIBLE'				=> 'Tämä CAPTCHA on itse asiassa näkymätön. Voit varmistaa sen toimivuuden siitä, että sivun oikeaan alakulmaan ilmestyy pieni kuvake.',
	'RECAPTCHA_V3_LOGIN_ERROR_ATTEMPTS'	=> 'Olet yrittänyt kirjautua sisään liian monta kertaa antamalla virheellisen käyttäjätunnuksen tai salasanan.<br>Seuraaviin yrityksiin käytetään myös näkymätöntä reCAPTCHA v3 -varmistushaastetta käyttäjätunnuksen ja salasanan lisäksi.',

	'RECAPTCHA_PUBLIC'				=> 'Sivuston avain',
	'RECAPTCHA_PUBLIC_EXPLAIN'		=> 'Sivustosi reCAPTCHA-avain. Avaimia voi hankkia osoitteesta <a href="https://www.google.com/recaptcha">www.google.com/recaptcha</a>. Käytä reCAPTCHA v2 &gt; Invisible reCAPTCHA badge -tyyppiä.',
	'RECAPTCHA_V3_PUBLIC_EXPLAIN'	=> 'Sivustosi reCAPTCHA-avain. Avaimia voi hankkia osoitteesta <a href="https://www.google.com/recaptcha">www.google.com/recaptcha</a>. Käytä reCAPTCHA v3 -tyyppiä.',
	'RECAPTCHA_PRIVATE'				=> 'Salainen avain',
	'RECAPTCHA_PRIVATE_EXPLAIN'		=> 'Salainen reCAPTCHA-avaimesi. Avaimia voi hankkia osoitteesta <a href="https://www.google.com/recaptcha">www.google.com/recaptcha</a>. Käytä reCAPTCHA v2 &gt; Invisible reCAPTCHA badge -tyyppiä.',
	'RECAPTCHA_V3_PRIVATE_EXPLAIN'	=> 'Salainen reCAPTCHA-avaimesi. Avaimia voi hankkia osoitteesta <a href="https://www.google.com/recaptcha">www.google.com/recaptcha</a>. Käytä reCAPTCHA v3 -tyyppiä.',

	'RECAPTCHA_V3_DOMAIN'				=> 'Pyynnön verkkotunnus',
	'RECAPTCHA_V3_DOMAIN_EXPLAIN'		=> 'Verkkotunnus, josta komentosarja haetaan ja jota käytetään pyynnön vahvistamisessa.<br>Käytä verkkotunnusta <samp>recaptcha.net</samp>, jos <samp>google.com</samp> ei ole saavutettavissa.',

	'RECAPTCHA_V3_METHOD'				=> 'Pyyntötapa',
	'RECAPTCHA_V3_METHOD_EXPLAIN'		=> 'Tapa, jota käytetään pyynnön vahvistamisessa.<br>Poissa käytöstä olevat vaihtoehdot eivät ole käytettävissä asetuksillasi.',
	'RECAPTCHA_V3_METHOD_CURL'			=> 'cURL',
	'RECAPTCHA_V3_METHOD_POST'			=> 'POST',
	'RECAPTCHA_V3_METHOD_SOCKET'		=> 'Socket',

	'RECAPTCHA_V3_THRESHOLD_DEFAULT'			=> 'Oletusraja-arvo',
	'RECAPTCHA_V3_THRESHOLD_DEFAULT_EXPLAIN'	=> 'Käytetään, kun mikään muista toiminnoista ei sovellu.',
	'RECAPTCHA_V3_THRESHOLD_LOGIN'				=> 'Sisäänkirjautumisen raja-arvo',
	'RECAPTCHA_V3_THRESHOLD_POST'				=> 'Viestin raja-arvo',
	'RECAPTCHA_V3_THRESHOLD_REGISTER'			=> 'Rekisteröitymisen raja-arvo',
	'RECAPTCHA_V3_THRESHOLD_REPORT'				=> 'Raportin raja-arvo',
	'RECAPTCHA_V3_THRESHOLDS'					=> 'Raja-arvot',
	'RECAPTCHA_V3_THRESHOLDS_EXPLAIN'			=> 'reCAPTCHA v3 palauttaa pistemäärän (<samp>1.0</samp> on hyvin todennäköisesti aito käyttäjä, <samp>0.0</samp> hyvin todennäköisesti botti). Tässä voit asettaa kullekin toiminnolle vähimmäispistemäärän.',
	'EMPTY_RECAPTCHA_V3_REQUEST_METHOD'			=> 'reCAPTCHA v3 vaatii, että valitset käytettävissä olevan pyyntötavan, jota käytetään pyynnön vahvistamisessa.',
]);
