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

// Forum Admin
$lang = array_merge($lang, array(
	'AUTO_PRUNE_DAYS'			=> 'Automaattinen siivous viestin iän mukaan',
	'AUTO_PRUNE_DAYS_EXPLAIN'	=> 'Päivien määrä viimeisestä viestistä, jonka jälkeen viestiketju poistetaan.',
	'AUTO_PRUNE_FREQ'			=> 'Automaattisen siivouksen tiheys',
	'AUTO_PRUNE_FREQ_EXPLAIN'	=> 'Siivousten välinen aika päivinä.',
	'AUTO_PRUNE_VIEWED'			=> 'Automaattinen siivous viimeisimmän katselukerran mukaan',
	'AUTO_PRUNE_VIEWED_EXPLAIN'	=> 'Päivien määrä viestiketjun viimeisestä katselukerrasta, jonka jälkeen viestiketju poistetaan.',
	'AUTO_PRUNE_SHADOW_FREQ'	=> 'Varjoviestiketjujen automaattisen siivouksen tiheys',
	'AUTO_PRUNE_SHADOW_DAYS'	=> 'Varjoviestiketjujen ikä automaattisessa siivouksessa',
	'AUTO_PRUNE_SHADOW_DAYS_EXPLAIN'	=> 'Päivien määrä, jonka jälkeen varjoviestiketju poistetaan.',
	'AUTO_PRUNE_SHADOW_FREQ_EXPLAIN'	=> 'Siivousten välinen aika päivinä.',

	'CONTINUE'						=> 'Jatka',
	'COPY_PERMISSIONS'				=> 'Kopioi oikeudet alueelta',
	'COPY_PERMISSIONS_EXPLAIN'		=> 'Voit helpottaa uuden alueen oikeuksien asettamista kopioimalla oikeudet joltakin olemassa olevalta alueelta.',
	'COPY_PERMISSIONS_ADD_EXPLAIN'	=> 'Kun alue on luotu, sillä on samat oikeudet kuin valitsemallasi alueella. Jos yhtään aluetta ei ole valittuna, uusi alue on piilotettuna, kunnes sen oikeudet on asetettu.',
	'COPY_PERMISSIONS_EDIT_EXPLAIN'	=> 'Jos kopioit oikeudet, alueella on samat oikeudet kuin täällä valitsemallasi alueella. Tämä korvaa kaikki alueelle aiemmin asetetut oikeudet valitsemasi alueen oikeuksilla. Jos yhtään aluetta ei ole valittu, nykyiset oikeudet säilyvät.',
	'COPY_TO_ACL'					=> 'Voit vaihtoehtoisesti %sasettaa oikeudet%s käsin tälle alueelle.',
	'CREATE_FORUM'					=> 'Luo uusi keskustelualue',

	'DECIDE_MOVE_DELETE_CONTENT'		=> 'Poista sisältö tai siirrä alueelle',
	'DECIDE_MOVE_DELETE_SUBFORUMS'		=> 'Poista sisäalueet tai siirrä alueelle',
	'DEFAULT_STYLE'						=> 'Oletustyyli',
	'DELETE_ALL_POSTS'					=> 'Poista viestit',
	'DELETE_SUBFORUMS'					=> 'Poista sisäalueet ja viestit',
	'DISPLAY_ACTIVE_TOPICS'				=> 'Ota aktiiviset viestiketjut käyttöön',
	'DISPLAY_ACTIVE_TOPICS_EXPLAIN'		=> 'Jos tämä on otettu käyttöön, valittujen sisäalueiden aktiiviset viestiketjut näytetään tämän kategorian alla.',

	'EDIT_FORUM'					=> 'Muokkaa keskustelualuetta',
	'ENABLE_INDEXING'				=> 'Ota hakuindeksointi käyttöön',
	'ENABLE_INDEXING_EXPLAIN'		=> 'Jos tämä on otettu käyttöön, tälle alueelle lähetetyt viestit indeksoidaan hakua varten.',
	'ENABLE_POST_REVIEW'			=> 'Ota viestien tarkistus käyttöön',
	'ENABLE_POST_REVIEW_EXPLAIN'	=> 'Jos tämä on otettu käyttöön, käyttäjät voivat tarkistaa viestinsä, jos viestiketjuun on tullut uusia viestejä heidän kirjoittaessaan omaansa. Tämä tulisi poistaa käytöstä chat-tyyppisiltä keskustelualueilta.',
	'ENABLE_QUICK_REPLY'			=> 'Ota pikavastaus käyttöön',
	'ENABLE_QUICK_REPLY_EXPLAIN'	=> 'Ottaa pikavastauksen käyttöön tälle alueelle. Tätä asetusta ei huomioida, jos pikavastaus on poistettu käytöstä koko keskustelufoorumilla. Pikavastaus näytetään vain käyttäjille, joilla on oikeus kirjoittaa tälle alueelle.',
	'ENABLE_RECENT'					=> 'Näytä aktiiviset viestiketjut',
	'ENABLE_RECENT_EXPLAIN'			=> 'Jos tämä on otettu käyttöön, tälle alueelle luodut viestiketjut näytetään aktiivisten viestiketjujen listassa.',
	'ENABLE_TOPIC_ICONS'			=> 'Ota viestiketjujen kuvakkeet käyttöön',

	'FORUM_ADMIN'						=> 'Keskustelualueen ylläpito',
	'FORUM_ADMIN_EXPLAIN'				=> 'phpBB3:ssa kaikki perustuu alueisiin. Kategoria on vain erityinen alueen tyyppi. Jokaisella alueella voi olla rajoittamaton määrä sisäalueita, ja voit määrittää jokaiselle erikseen, voiko siihen lähettää viestejä (eli toimiiko se kuten vanha kategoria). Täällä voit lisätä, muokata, poistaa ja lukita yksittäisiä alueita, poistaa niiden lukituksen sekä asettaa joitakin lisäasetuksia. Jos alueen viestit ja viestiketjut ovat menneet epätahtiin, voit myös synkronoida alueen uudelleen. <strong>Uusille alueille täytyy kopioida tai asettaa asianmukaiset oikeudet, jotta ne tulevat näkyviin.</strong>',
	'FORUM_AUTO_PRUNE'					=> 'Ota automaattinen siivous käyttöön',
	'FORUM_AUTO_PRUNE_EXPLAIN'			=> 'Siivoaa alueelta viestiketjut. Aseta tiheyden ja iän parametrit alla.',
	'FORUM_CREATED'						=> 'Keskustelualue on luotu.',
	'FORUM_DATA_NEGATIVE'				=> 'Siivoamisen parametrit eivät voi olla negatiivisia.',
	'FORUM_DESC_TOO_LONG'				=> 'Alueen kuvaus on liian pitkä. Kuvauksen tulee olla alle 4000 merkkiä.',
	'FORUM_DELETE'						=> 'Poista keskustelualue',
	'FORUM_DELETE_EXPLAIN'				=> 'Alla olevalla lomakkeella voit poistaa alueen. Jos alueelle voi lähettää viestejä, voit päättää, minne siirrät kaikki sen sisältämät viestiketjut (tai alueet).',
	'FORUM_DELETED'						=> 'Keskustelualue on poistettu.',
	'FORUM_DESC'						=> 'Kuvaus',
	'FORUM_DESC_EXPLAIN'				=> 'Tähän kirjoitettu HTML-koodi näytetään sellaisenaan. Jos valittu alueen tyyppi on kategoria, kuvausta ei käytetä.',
	'FORUM_EDIT_EXPLAIN'				=> 'Voit muokata tätä aluetta alla olevalla lomakkeella. Huomaa, että valvonnan ja viestimäärän laskemisen asetukset määritetään alueen oikeuksilla jokaiselle käyttäjälle tai ryhmälle.',
	'FORUM_IMAGE'						=> 'Alueen kuva',
	'FORUM_IMAGE_EXPLAIN'				=> 'Alueeseen liitettävän lisäkuvan sijainti suhteessa phpBB:n juurihakemistoon.',
	'FORUM_IMAGE_NO_EXIST'				=> 'Antamaasi kuvaa ei ole olemassa',
	'FORUM_LINK_EXPLAIN'				=> 'Täysi URL (protokolla, esimerkiksi <samp>http://</samp>, mukaan lukien), johon käyttäjä ohjataan tätä aluetta napsautettaessa. Esimerkiksi <samp>http://www.phpbb.com/</samp>.',
	'FORUM_LINK_TRACK'					=> 'Pidä kirjaa uudelleenohjauksista',
	'FORUM_LINK_TRACK_EXPLAIN'			=> 'Tallentaa, kuinka monta kertaa alueen linkkiä on napsautettu.',
	'FORUM_NAME'						=> 'Alueen nimi',
	'FORUM_NAME_EMPTY'					=> 'Anna alueelle nimi.',
	'FORUM_NAME_EMOJI'					=> 'Antamasi alueen nimi ei kelpaa.<br>Se sisältää seuraavia merkkejä, joita ei tueta:<br>%s',
	'FORUM_PARENT'						=> 'Isäntäalue',
	'FORUM_PASSWORD'					=> 'Alueen salasana',
	'FORUM_PASSWORD_CONFIRM'			=> 'Vahvista alueen salasana',
	'FORUM_PASSWORD_CONFIRM_EXPLAIN'	=> 'Tämä tarvitaan vain, jos asetat alueelle salasanan.',
	'FORUM_PASSWORD_EXPLAIN'			=> 'Määrittää salasanan tälle alueelle. Käytä mieluummin oikeusjärjestelmää.',
	'FORUM_PASSWORD_UNSET'				=> 'Poista alueen salasana',
	'FORUM_PASSWORD_UNSET_EXPLAIN'		=> 'Valitse tämä, jos haluat poistaa alueen salasanan.',
	'FORUM_PASSWORD_OLD'				=> 'Alueen salasana käyttää vanhaa tiivistemenetelmää, ja se pitäisi vaihtaa.',
	'FORUM_PASSWORD_MISMATCH'			=> 'Antamasi salasanat eivät täsmää.',
	'FORUM_PRUNE_SETTINGS'				=> 'Alueen siivousasetukset',
	'FORUM_PRUNE_SHADOW'				=> 'Ota varjoviestiketjujen automaattinen siivous käyttöön',
	'FORUM_PRUNE_SHADOW_EXPLAIN'			=> 'Siivoaa alueelta varjoviestiketjut. Aseta tiheyden ja iän parametrit alla.',
	'FORUM_RESYNCED'					=> 'Alue ”%s” on synkronoitu uudelleen',
	'FORUM_RULES_EXPLAIN'				=> 'Alueen säännöt näytetään kaikilla alueen sivuilla.',
	'FORUM_RULES_LINK'					=> 'Linkki alueen sääntöihin',
	'FORUM_RULES_LINK_EXPLAIN'			=> 'Voit antaa tässä sen sivun tai viestin URL-osoitteen, jossa alueen säännöt ovat. Tämä asetus ohittaa kirjoittamasi sääntötekstin.',
	'FORUM_RULES_PREVIEW'				=> 'Sääntöjen esikatselu',
	'FORUM_RULES_TOO_LONG'				=> 'Alueen sääntöjen tulee olla alle 4000 merkkiä.',
	'FORUM_SETTINGS'					=> 'Alueen asetukset',
	'FORUM_STATUS'						=> 'Alueen tila',
	'FORUM_STYLE'						=> 'Alueen tyyli',
	'FORUM_TOPICS_PAGE'					=> 'Viestiketjuja sivulla',
	'FORUM_TOPICS_PAGE_EXPLAIN'			=> 'Jos arvo ei ole nolla, se ohittaa viestiketjujen oletusmäärän sivua kohti.',
	'FORUM_TYPE'						=> 'Alueen tyyppi',
	'FORUM_UPDATED'						=> 'Alueen tiedot on päivitetty.',

	'FORUM_WITH_SUBFORUMS_NOT_TO_LINK'		=> 'Olet vaihtamassa kirjoitettavissa olevaa aluetta, jolla on sisäalueita, linkiksi. Siirrä sisäalueet pois tältä alueelta ennen jatkamista. Muussa tapauksessa et enää näe tähän alueeseen kytkettyjä sisäalueita.',

	'GENERAL_FORUM_SETTINGS'	=> 'Alueen yleiset asetukset',

	'LINK'						=> 'Linkki',
	'LIMIT_SUBFORUMS'			=> 'Rajoita selite suoriin sisäalueisiin',
	'LIMIT_SUBFORUMS_EXPLAIN'	=> 'Rajoittaa näytettävät sisäalueet niihin sisäalueisiin, jotka ovat nykyisen alueen suoria jälkeläisiä (lapsia). Kun tämä on poistettu käytöstä, selitteessä näytetään kaikki sisäalueet, joilla on käytössä ”Näytä sisäalueet selitteessä” -asetus, syvyydestä riippumatta.',
	'LIST_INDEX'				=> 'Näytä sisäalue isäntäalueen selitteessä',
	'LIST_INDEX_EXPLAIN'		=> 'Näyttää tämän alueen etusivulla ja muualla linkkinä isäntäalueensa selitteessä, jos isäntäalueen ”Näytä sisäalueet selitteessä” -asetus on käytössä.',
	'LIST_SUBFORUMS'			=> 'Näytä sisäalueet selitteessä',
	'LIST_SUBFORUMS_EXPLAIN'	=> 'Näyttää tämän alueen sisäalueet etusivulla ja muualla linkkinä selitteessä, jos niiden ”Näytä sisäalue isäntäalueen selitteessä” -asetus on käytössä.',
	'LOCKED'					=> 'Lukittu',

	'MOVE_POSTS_NO_POSTABLE_FORUM'	=> 'Valitsemallesi alueelle ei voi siirtää viestejä. Valitse alue, jolle voi lähettää viestejä.',
	'MOVE_POSTS_TO'					=> 'Siirrä viestit alueelle',
	'MOVE_SUBFORUMS_TO'				=> 'Siirrä sisäalueet alueelle',

	'NO_DESTINATION_FORUM'			=> 'Et ole määritellyt aluetta, johon tämän sisältö voidaan siirtää.',
	'NO_FORUM_ACTION'				=> 'Et ole määrittänyt, mitä alueen sisällölle tehdään.',
	'NO_PARENT'						=> 'Ei isäntäaluetta',
	'NO_PERMISSIONS'				=> 'Älä kopioi oikeuksia',
	'NO_PERMISSION_FORUM_ADD'		=> 'Sinulla ei ole tarvittavia oikeuksia uusien alueiden lisäämiseen.',
	'NO_PERMISSION_FORUM_DELETE'	=> 'Sinulla ei ole tarvittavia oikeuksia alueiden poistamiseen.',

	'PARENT_IS_LINK_FORUM'		=> 'Valitsemasi isäntäalue on linkki. Linkkinä toimivat alueet eivät voi pitää sisällään muita alueita. Valitse isäntäalueeksi kategoria tai alue.',
	'PARENT_NOT_EXIST'			=> 'Isäntäaluetta ei ole olemassa.',
	'PRUNE_ANNOUNCEMENTS'		=> 'Siivoa tiedotteet',
	'PRUNE_STICKY'				=> 'Siivoa kiinnitetyt viestiketjut',
	'PRUNE_OLD_POLLS'			=> 'Siivoa vanhat äänestykset',
	'PRUNE_OLD_POLLS_EXPLAIN'	=> 'Poistaa viestiketjut, joiden äänestyksiin ei ole annettu ääniä asettamasi viestin iän (päivinä) aikana.',

	'REDIRECT_ACL'	=> 'Nyt voit asettaa %starvittavat oikeudet%s tälle alueelle.',

	'SYNC_IN_PROGRESS'			=> 'Synkronoidaan aluetta',
	'SYNC_IN_PROGRESS_EXPLAIN'	=> 'Synkronoidaan uudelleen viestiketjuja %1$d/%2$d.',

	'TYPE_CAT'			=> 'Kategoria',
	'TYPE_FORUM'		=> 'Alue',
	'TYPE_LINK'			=> 'Linkki',

	'UNLOCKED'			=> 'Lukitsematon',
));
