<?php
/**
*
* This file is part of the Finnish language pack
*
* @copyright (c) phpBB Suomi <https://www.phpbbsuomi.com>
* @license GNU General Public License, version 2 (GPL-2.0)
*
*/

if (!defined('IN_PHPBB'))
{
	exit;
}

/**
* DO NOT CHANGE
*/
if (empty($lang) || !is_array($lang))
{
	$lang = array();
}

// DEVELOPERS PLEASE NOTE
//
// Placeholders can now contain order information, e.g. instead of
// 'Page %s of %s' you can (and should) write 'Page %1$s of %2$s', this allows
// translators to re-order the output of data while ensuring it remains correct
//
// You do not need this where single placeholders are used, e.g. 'Message %d' is fine
// equally where a string contains only two placeholders which are used to wrap text
// in a url you again do not need to specify an order e.g., 'Click %sHERE%s' is fine

$lang = array_merge($lang, array(
	'CLI_APCU_CACHE_NOTICE'				=> 'APCu-välimuisti täytyy tyhjentää ylläpidon hallintapaneelista.',

	'CLI_CONFIG_CANNOT_CACHED'			=> 'Käytä tätä valintaa, jos asetus muuttuu niin usein, ettei sen tallentaminen välimuistiin ole tehokasta.',
	'CLI_CONFIG_CURRENT'				=> 'Nykyinen asetusarvo; käytä totuusarvoille arvoja 0 ja 1',
	'CLI_CONFIG_DELETE_SUCCESS'			=> 'Asetus %s poistettiin onnistuneesti.',
	'CLI_CONFIG_NEW'					=> 'Uusi asetusarvo; käytä totuusarvoille arvoja 0 ja 1',
	'CLI_CONFIG_NOT_EXISTS'				=> 'Asetusta %s ei ole olemassa',
	'CLI_CONFIG_OPTION_NAME'			=> 'Asetuksen nimi',
	'CLI_CONFIG_PRINT_WITHOUT_NEWLINE'	=> 'Käytä tätä valintaa, jos arvo tulostetaan ilman rivinvaihtoa lopussa.',
	'CLI_CONFIG_INCREMENT_BY'			=> 'Määrä, jolla arvoa kasvatetaan',
	'CLI_CONFIG_INCREMENT_SUCCESS'		=> 'Asetuksen %s arvoa kasvatettiin onnistuneesti',
	'CLI_CONFIG_SET_FAILURE'			=> 'Asetusta %s ei voitu asettaa',
	'CLI_CONFIG_SET_SUCCESS'			=> 'Asetus %s asetettiin onnistuneesti',

	'CLI_DESCRIPTION_CRON_LIST'					=> 'Tulostaa luettelon valmiista ja ei-valmiista cron-tehtävistä.',
	'CLI_DESCRIPTION_CRON_RUN'					=> 'Suorittaa kaikki valmiit cron-tehtävät.',
	'CLI_DESCRIPTION_CRON_RUN_ARGUMENT_1'		=> 'Suoritettavan tehtävän nimi',
	'CLI_DESCRIPTION_DB_LIST'					=> 'Listaa kaikki asennetut ja saatavilla olevat migraatiot.',
	'CLI_DESCRIPTION_DB_MIGRATE'				=> 'Päivittää tietokannan suorittamalla migraatiot.',
	'CLI_DESCRIPTION_DB_REVERT'					=> 'Peruuttaa migraation.',
	'CLI_DESCRIPTION_DELETE_CONFIG'				=> 'Poistaa asetuksen',
	'CLI_DESCRIPTION_DISABLE_EXTENSION'			=> 'Poistaa määritetyn laajennuksen käytöstä.',
	'CLI_DESCRIPTION_ENABLE_EXTENSION'			=> 'Ottaa määritetyn laajennuksen käyttöön.',
	'CLI_DESCRIPTION_FIND_MIGRATIONS'			=> 'Etsii migraatiot, joista mikään ei ole riippuvainen.',
	'CLI_DESCRIPTION_FIX_LEFT_RIGHT_IDS'		=> 'Korjaa keskustelualueiden ja moduulien puurakenteen.',
	'CLI_DESCRIPTION_GET_CONFIG'				=> 'Hakee asetuksen arvon',
	'CLI_DESCRIPTION_INCREMENT_CONFIG'			=> 'Kasvattaa asetuksen kokonaislukuarvoa',
	'CLI_DESCRIPTION_LIST_EXTENSIONS'			=> 'Listaa kaikki tietokannan ja tiedostojärjestelmän laajennukset.',

	'CLI_DESCRIPTION_OPTION_ENV'				=> 'Ympäristön nimi.',
	'CLI_DESCRIPTION_OPTION_SAFE_MODE'			=> 'Suorita vikasietotilassa (ilman laajennuksia).',
	'CLI_DESCRIPTION_OPTION_SHELL'				=> 'Käynnistä komentotulkki (shell).',

	'CLI_DESCRIPTION_PURGE_EXTENSION'			=> 'Poistaa määritetyn laajennuksen tiedot.',

	'CLI_DESCRIPTION_REPARSER_LIST'						=> 'Listaa tekstityypit, jotka voidaan käsitellä uudelleen.',
	'CLI_DESCRIPTION_REPARSER_AVAILABLE'				=> 'Saatavilla olevat uudelleenkäsittelijät:',
	'CLI_DESCRIPTION_REPARSER_REPARSE'					=> 'Käsittelee tallennetun tekstin uudelleen nykyisillä text_formatter-palveluilla.',
	'CLI_DESCRIPTION_REPARSER_REPARSE_ARG_1'			=> 'Uudelleenkäsiteltävän tekstin tyyppi. Jätä tyhjäksi käsitelläksesi kaiken uudelleen.',
	'CLI_DESCRIPTION_REPARSER_REPARSE_OPT_DRY_RUN'		=> 'Älä tallenna muutoksia; näytä vain, mitä tapahtuisi',
	'CLI_DESCRIPTION_REPARSER_REPARSE_OPT_FORCE_BBCODE'	=> 'Käsittele kaikki BBCodet uudelleen poikkeuksetta. Huomaa, että myös aiemmin käytöstä poistetut BBCodet käsitellään uudelleen, otetaan käyttöön ja näytetään kokonaan.',
	'CLI_DESCRIPTION_REPARSER_REPARSE_OPT_RANGE_MIN'	=> 'Alin käsiteltävä tietueen ID',
	'CLI_DESCRIPTION_REPARSER_REPARSE_OPT_RANGE_MAX'	=> 'Ylin käsiteltävä tietueen ID',
	'CLI_DESCRIPTION_REPARSER_REPARSE_OPT_RANGE_SIZE'	=> 'Kerralla käsiteltävien tietueiden likimääräinen määrä',
	'CLI_DESCRIPTION_REPARSER_REPARSE_OPT_RESUME'		=> 'Aloita uudelleenkäsittely siitä, mihin edellinen suoritus päättyi',

	'CLI_DESCRIPTION_SET_ATOMIC_CONFIG'					=> 'Asettaa asetuksen arvon vain, jos vanha arvo vastaa nykyistä arvoa',
	'CLI_DESCRIPTION_SET_CONFIG'						=> 'Asettaa asetuksen arvon',

	'CLI_DESCRIPTION_THUMBNAIL_DELETE'					=> 'Poistaa kaikki pienoiskuvat.',
	'CLI_DESCRIPTION_THUMBNAIL_GENERATE'				=> 'Luo kaikki puuttuvat pienoiskuvat.',
	'CLI_DESCRIPTION_THUMBNAIL_RECREATE'				=> 'Luo uudelleen kaikki pienoiskuvat.',

	'CLI_DESCRIPTION_UPDATE_CHECK'					=> 'Tarkistaa, onko keskustelufoorumi ajan tasalla.',
	'CLI_DESCRIPTION_UPDATE_CHECK_ARGUMENT_1'		=> 'Tarkistettavan laajennuksen nimi (jos all, tarkistaa kaikki)',
	'CLI_DESCRIPTION_UPDATE_CHECK_OPTION_CACHE'		=> 'Suorita tarkistuskomento välimuistia käyttäen.',
	'CLI_DESCRIPTION_UPDATE_CHECK_OPTION_STABILITY'	=> 'Suorita komento niin, että se tarkistaa vain vakaat tai vain epävakaat versiot.',

	'CLI_DESCRIPTION_UPDATE_HASH_BCRYPT'		=> 'Päivittää vanhentuneet salasanatiivisteet käyttämään bcryptiä.',

	'CLI_ERROR_INVALID_STABILITY' => 'Arvo ”%s” ei kelpaa: sen on oltava ”stable” tai ”unstable”.',

	'CLI_DESCRIPTION_USER_ACTIVATE'				=> 'Aktivoi käyttäjätilin (tai poistaa sen aktivoinnin).',
	'CLI_DESCRIPTION_USER_ACTIVATE_USERNAME'	=> 'Aktivoitavan tilin käyttäjätunnus.',
	'CLI_DESCRIPTION_USER_ACTIVATE_DEACTIVATE'	=> 'Poista käyttäjän tilin aktivointi',
	'CLI_DESCRIPTION_USER_ACTIVATE_ACTIVE'		=> 'Käyttäjä on jo aktivoitu.',
	'CLI_DESCRIPTION_USER_ACTIVATE_INACTIVE'	=> 'Käyttäjä on jo aktivoimaton.',
	'CLI_DESCRIPTION_USER_ADD'					=> 'Lisää uuden käyttäjän.',
	'CLI_DESCRIPTION_USER_ADD_OPTION_USERNAME'	=> 'Uuden käyttäjän käyttäjätunnus',
	'CLI_DESCRIPTION_USER_ADD_OPTION_PASSWORD'	=> 'Uuden käyttäjän salasana',
	'CLI_DESCRIPTION_USER_ADD_OPTION_EMAIL'		=> 'Uuden käyttäjän sähköpostiosoite',
	'CLI_DESCRIPTION_USER_ADD_OPTION_NOTIFY'	=> 'Lähetä tilin aktivointisähköposti uudelle käyttäjälle (ei lähetetä oletuksena)',
	'CLI_DESCRIPTION_USER_DELETE'				=> 'Poistaa käyttäjätilin.',
	'CLI_DESCRIPTION_USER_DELETE_USERNAME'		=> 'Poistettavan käyttäjän käyttäjätunnus',
	'CLI_DESCRIPTION_USER_DELETE_ID'			=> 'Poistaa käyttäjätilejä ID:n perusteella.',
	'CLI_DESCRIPTION_USER_DELETE_ID_OPTION_ID'	=> 'Poistettavien käyttäjien ID:t',
	'CLI_DESCRIPTION_USER_DELETE_OPTION_POSTS'	=> 'Poista kaikki käyttäjän viestit. Ilman tätä valintaa käyttäjän viestit säilyvät.',
	'CLI_DESCRIPTION_USER_RECLEAN'				=> 'Normalisoi käyttäjätunnukset uudelleen.',

	'CLI_EXTENSION_DISABLE_FAILURE'		=> 'Laajennusta %s ei voitu poistaa käytöstä',
	'CLI_EXTENSION_DISABLE_SUCCESS'		=> 'Laajennus %s poistettiin käytöstä onnistuneesti',
	'CLI_EXTENSION_DISABLED'			=> 'Laajennus %s ei ole käytössä',
	'CLI_EXTENSION_ENABLE_FAILURE'		=> 'Laajennusta %s ei voitu ottaa käyttöön',
	'CLI_EXTENSION_ENABLE_SUCCESS'		=> 'Laajennus %s otettiin käyttöön onnistuneesti',
	'CLI_EXTENSION_ENABLED'				=> 'Laajennus %s on jo käytössä',
	'CLI_EXTENSION_NOT_EXIST'			=> 'Laajennusta %s ei ole olemassa',
	'CLI_EXTENSION_NAME'				=> 'Laajennuksen nimi',
	'CLI_EXTENSION_PURGE_FAILURE'		=> 'Laajennuksen %s tietoja ei voitu poistaa',
	'CLI_EXTENSION_PURGE_SUCCESS'		=> 'Laajennuksen %s tiedot poistettiin onnistuneesti',
	'CLI_EXTENSION_UPDATE_FAILURE'		=> 'Laajennusta %s ei voitu päivittää',
	'CLI_EXTENSION_UPDATE_SUCCESS'		=> 'Laajennus %s päivitettiin onnistuneesti',
	'CLI_EXTENSION_NOT_FOUND'			=> 'Laajennuksia ei löytynyt.',
	'CLI_EXTENSION_NOT_ENABLEABLE'		=> 'Laajennusta %s ei voi ottaa käyttöön.',
	'CLI_EXTENSIONS_AVAILABLE'			=> 'Käytettävissä',
	'CLI_EXTENSIONS_DISABLED'			=> 'Poissa käytöstä',
	'CLI_EXTENSIONS_ENABLED'			=> 'Käytössä',

	'CLI_FIXUP_FIX_LEFT_RIGHT_IDS_SUCCESS'		=> 'Keskustelualueiden ja moduulien puurakenne on korjattu onnistuneesti.',
	'CLI_FIXUP_UPDATE_HASH_BCRYPT_SUCCESS'		=> 'Vanhentuneet salasanatiivisteet päivitettiin onnistuneesti bcryptiin.',

	'CLI_MIGRATION_NAME'					=> 'Migraation nimi nimiavaruus mukaan lukien (käytä kauttaviivoja kenoviivojen sijaan välttääksesi ongelmat).',
	'CLI_MIGRATIONS_AVAILABLE'				=> 'Saatavilla olevat migraatiot',
	'CLI_MIGRATIONS_INSTALLED'				=> 'Asennetut migraatiot',
	'CLI_MIGRATIONS_ONLY_AVAILABLE'		    => 'Näytä vain saatavilla olevat migraatiot',
	'CLI_MIGRATIONS_EMPTY'                  => 'Ei migraatioita.',

	'CLI_REPARSER_REPARSE_REPARSING'		=> 'Käsitellään uudelleen %1$s (väli %2$d..%3$d)',
	'CLI_REPARSER_REPARSE_REPARSING_START'	=> 'Käsitellään uudelleen %s...',
	'CLI_REPARSER_REPARSE_SUCCESS'			=> 'Uudelleenkäsittely päättyi onnistuneesti',

	// In all the case %1$s is the logical name of the file and %2$s the real name on the filesystem
	// eg: big_image.png (2_a51529ae7932008cf8454a95af84cacd) generated.
	'CLI_THUMBNAIL_DELETED'		=> '%1$s (%2$s) poistettu.',
	'CLI_THUMBNAIL_DELETING'	=> 'Poistetaan pienoiskuvia',
	'CLI_THUMBNAIL_SKIPPED'		=> '%1$s (%2$s) ohitettu.',
	'CLI_THUMBNAIL_GENERATED'	=> '%1$s (%2$s) luotu.',
	'CLI_THUMBNAIL_GENERATING'	=> 'Luodaan pienoiskuvia',
	'CLI_THUMBNAIL_GENERATING_DONE'	=> 'Kaikki pienoiskuvat on luotu uudelleen.',
	'CLI_THUMBNAIL_DELETING_DONE'	=> 'Kaikki pienoiskuvat on poistettu.',

	'CLI_THUMBNAIL_NOTHING_TO_GENERATE'	=> 'Ei luotavia pienoiskuvia.',
	'CLI_THUMBNAIL_NOTHING_TO_DELETE'	=> 'Ei poistettavia pienoiskuvia.',

	'CLI_USER_ADD_SUCCESS'			=> 'Käyttäjä %s lisättiin onnistuneesti.',
	'CLI_USER_DELETE_CONFIRM'		=> 'Haluatko varmasti poistaa käyttäjän ’%s’? [y/N]',
	'CLI_USER_DELETE_ID_CONFIRM'	=> 'Haluatko varmasti poistaa käyttäjät, joiden ID:t ovat ’%s’? [y/N]',
	'CLI_USER_DELETE_ID_SUCCESS'	=> 'Käyttäjät poistettiin onnistuneesti ID:n perusteella.',
	'CLI_USER_DELETE_ID_START'		=> 'Poistetaan käyttäjiä ID:n perusteella',
	'CLI_USER_DELETE_NONE'			=> 'Yhtään käyttäjää ei poistettu ID:n perusteella.',
	'CLI_USER_RECLEAN_START'		=> 'Normalisoidaan käyttäjätunnukset uudelleen',
	'CLI_USER_RECLEAN_DONE'			=> [
		0	=> 'Uudelleennormalisointi päättyi. Yhtään käyttäjätunnusta ei tarvinnut normalisoida.',
		1	=> 'Uudelleennormalisointi päättyi. %d käyttäjätunnus normalisoitiin.',
		2	=> 'Uudelleennormalisointi päättyi. %d käyttäjätunnusta normalisoitiin.',
	],
));

// Additional help for commands.
$lang = array_merge($lang, array(
	'CLI_HELP_CRON_RUN'			=> $lang['CLI_DESCRIPTION_CRON_RUN'] . ' Voit halutessasi antaa cron-tehtävän nimen, jolloin vain kyseinen tehtävä suoritetaan.',
	'CLI_HELP_USER_ACTIVATE'	=> 'Aktivoi käyttäjätili tai poista tilin aktivointi käyttämällä <info>--deactivate</info>-valintaa.
Jos haluat lähettää käyttäjälle aktivointisähköpostin, käytä <info>--send-email</info>-valintaa.',
	'CLI_HELP_USER_ADD'			=> 'Komento <info>%command.name%</info> lisää uuden käyttäjän:
Jos komento suoritetaan ilman valintoja, sinua pyydetään antamaan ne.
Jos haluat lähettää uudelle käyttäjälle sähköpostin, käytä <info>--send-email</info>-valintaa.',
	'CLI_HELP_USER_RECLEAN'		=> 'Käyttäjätunnusten uudelleennormalisointi käy läpi kaikki tallennetut käyttäjätunnukset ja varmistaa, että myös niiden normalisoidut versiot on tallennettu. Normalisoitu käyttäjätunnus on kirjainkoosta riippumaton, NFC-normalisoitu ja ASCII-merkeiksi muunnettu muoto.',
));
