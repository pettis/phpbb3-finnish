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

$lang = array_merge($lang, array(
	'HELP_FAQ_ATTACHMENTS_ALLOWED_ANSWER'	=> 'Kunkin keskustelufoorumin ylläpitäjä voi sallia tai kieltää tiettyjä liitetiedostotyyppejä. Jos et ole varma, mitä tiedostoja saa ladata, ota yhteyttä keskustelufoorumin ylläpitäjään saadaksesi apua.',
	'HELP_FAQ_ATTACHMENTS_ALLOWED_QUESTION'	=> 'Mitkä liitetiedostot ovat sallittuja tällä keskustelufoorumilla?',
	'HELP_FAQ_ATTACHMENTS_OWN_ANSWER'	=> 'Nähdäksesi listan lataamistasi liitetiedostoista mene käyttäjän hallintapaneeliin ja seuraa linkkejä liitetiedostojen osioon.',
	'HELP_FAQ_ATTACHMENTS_OWN_QUESTION'	=> 'Mistä löydän lähettämäni liitetiedostot?',

	'HELP_FAQ_BLOCK_ATTACHMENTS'	=> 'Liitetiedostot',
	'HELP_FAQ_BLOCK_BOOKMARKS'	=> 'Seuraaminen ja kirjanmerkit',
	'HELP_FAQ_BLOCK_FORMATTING'	=> 'Muotoilu ja viestiketjujen tyypit',
	'HELP_FAQ_BLOCK_FRIENDS'	=> 'Kaverit ja vihamiehet',
	'HELP_FAQ_BLOCK_GROUPS'	=> 'Käyttäjätasot ja ryhmät',
	'HELP_FAQ_BLOCK_ISSUES'	=> 'phpBB-asiat',
	'HELP_FAQ_BLOCK_LOGIN'	=> 'Kirjautumisen ja rekisteröitymisen ongelmat',
	'HELP_FAQ_BLOCK_PMS'	=> 'Yksityisviestit',
	'HELP_FAQ_BLOCK_POSTING'	=> 'Viestien lähetyksen ongelmat',
	'HELP_FAQ_BLOCK_SEARCH'	=> 'Keskustelualueilta hakeminen',
	'HELP_FAQ_BLOCK_USERSETTINGS'	=> 'Käyttäjän asetukset',

	'HELP_FAQ_BOOKMARKS_DIFFERENCE_ANSWER'	=> 'phpBB 3.0 -versiossa viestiketjujen kirjanmerkit toimivat kuten verkkoselaimen kirjanmerkit. Päivityksistä ei ilmoitettu sinulle. phpBB 3.1 -versiosta lähtien kirjanmerkit toimivat samaan tapaan kuin viestiketjun seuraaminen. Voit saada ilmoituksen, kun viestiketju, johon olet lisännyt kirjanmerkin, päivittyy. Seuraaminen puolestaan ilmoittaa sinulle, kun keskustelufoorumilla johonkin viestiketjuun tai keskustelualueelle tulee päivitys. Kirjanmerkkien ja seurannan ilmoitusasetukset voidaan määrittää käyttäjän hallintapaneelissa kohdassa ”Keskustelufoorumin asetukset”.',
	'HELP_FAQ_BOOKMARKS_DIFFERENCE_QUESTION'	=> 'Mikä ero on kirjanmerkillä ja seuraamisella?',
	'HELP_FAQ_BOOKMARKS_FORUM_ANSWER'	=> 'Seurataksesi haluamaasi keskustelualuetta valitse ”Seuraa aluetta” -linkki sivun alalaidasta, kun olet siirtynyt keskustelualueelle.',
	'HELP_FAQ_BOOKMARKS_FORUM_QUESTION'	=> 'Kuinka seuraan haluamiani keskustelualueita?',
	'HELP_FAQ_BOOKMARKS_REMOVE_ANSWER'	=> 'Poistaaksesi seurantasi mene käyttäjän hallintapaneelin kohtaan ”Seuratut”.',
	'HELP_FAQ_BOOKMARKS_REMOVE_QUESTION'	=> 'Kuinka poistan seurantani?',
	'HELP_FAQ_BOOKMARKS_TOPIC_ANSWER'	=> 'Voit lisätä kirjanmerkin tai seurata haluamaasi viestiketjua valitsemalla sopivan linkin ”Viestiketjun työkalut” -valikosta, joka on sijoitettu kätevästi viestiketjun ylä- ja alalaidan lähelle.<br />Kun vastaat viestiketjuun ja valitset vaihtoehdon ”Ilmoita minulle, kun viestiketjuun vastataan”, alat samalla seurata viestiketjua.',
	'HELP_FAQ_BOOKMARKS_TOPIC_QUESTION'	=> 'Kuinka lisään kirjanmerkin tai seuraan haluamaani viestiketjua?',

	'HELP_FAQ_FORMATTING_ANNOUNCEMENT_ANSWER'	=> 'Tiedotteet sisältävät usein tärkeää tietoa luettavana olevaa keskustelualuetta koskien, ja siksi ne tulisi lukea aina kun mahdollista. Tiedotteet näkyvät jokaisen sivun ylälaidassa niillä keskustelualueilla, joille ne on lähetetty. Kuten yleistiedotteiden kohdalla, tiedotteiden oikeudet antaa keskustelufoorumin ylläpitäjä.',
	'HELP_FAQ_FORMATTING_ANNOUNCEMENT_QUESTION'	=> 'Mitä ovat tiedotteet?',
	'HELP_FAQ_FORMATTING_BBOCDE_ANSWER'	=> 'BBCode on HTML-kielen tapainen toteutus, joka tarjoaa tiettyjen viestin osien muotoilumahdollisuuden. BBCoden käytöstä päättää ylläpitäjä, mutta se voidaan poistaa käytöstä myös viestikohtaisesti viestin kirjoituslomakkeella. BBCode itsessään on HTML:n kaltainen, mutta tagit merkitään kulmasulkeiden &lt; ja &gt; sijaan hakasulkeilla [ ja ]. BBCoden oppaan löydät viestinlähetyssivun kautta.',
	'HELP_FAQ_FORMATTING_BBOCDE_QUESTION'	=> 'Mikä on BBCode?',
	'HELP_FAQ_FORMATTING_GLOBAL_ANNOUNCE_ANSWER'	=> 'Yleistiedotteet sisältävät tärkeää tietoa ja sinun tulisi lukea ne aina kun on mahdollista. Ne näkyvät jokaisen keskustelualueen ylälaidassa ja käyttäjän hallintapaneelissa. Yleistiedotteiden oikeudet myöntää keskustelufoorumin ylläpitäjä.',
	'HELP_FAQ_FORMATTING_GLOBAL_ANNOUNCE_QUESTION'	=> 'Mitä ovat yleistiedotteet?',
	'HELP_FAQ_FORMATTING_HTML_ANSWER'	=> 'Ei. Tällä keskustelufoorumilla ei ole mahdollista lähettää HTML:ää siten, että se toimisi HTML-koodina. Yleisimmät HTML-muotoilut voi kuitenkin tehdä BBCoden avulla.',
	'HELP_FAQ_FORMATTING_HTML_QUESTION'	=> 'Onko HTML sallittu?',
	'HELP_FAQ_FORMATTING_ICONS_ANSWER'	=> 'Viestiketjujen kuvakkeet ovat kirjoittajan valitsemia kuvia, jotka liitetään viesteihin kuvaamaan niiden sisältöä. Viestiketjujen kuvakkeiden käyttömahdollisuus riippuu keskustelufoorumin ylläpitäjän määrittelemistä oikeuksista.',
	'HELP_FAQ_FORMATTING_ICONS_QUESTION'	=> 'Mitä ovat viestiketjujen kuvakkeet?',
	'HELP_FAQ_FORMATTING_IMAGES_ANSWER'	=> 'Kyllä, kuvia voidaan käyttää viesteissäsi. Jos ylläpitäjä on sallinut liitetiedostot, voit mahdollisesti ladata kuvan keskustelufoorumille. Muutoin sinun täytyy antaa osoite julkisesti saatavilla olevaan kuvaan, esim. http://www.example.com/my-picture.gif. Et voi antaa osoitetta omalla koneellasi oleviin kuviin (ellei se ole yleinen palvelin) tai kuviin, jotka ovat käyttäjätunnistuksen takana, esim. Hotmail- tai Yahoo-sähköpostilaatikot, salasanasuojatut sivustot, jne. Näyttääksesi kuvan, käytä BBCoden [img]-tagia.',
	'HELP_FAQ_FORMATTING_IMAGES_QUESTION'	=> 'Voinko lähettää kuvia?',
	'HELP_FAQ_FORMATTING_LOCKED_ANSWER'	=> 'Lukitut viestiketjut ovat viestiketjuja, joihin ei voi enää lähettää vastauksia ja joissa mahdolliset äänestykset ovat päättyneet automaattisesti. Viestiketjuja voidaan lukita useista syistä, ja lukituksen on tehnyt joko keskustelualueen valvoja tai keskustelufoorumin ylläpitäjä. Saatat myös pystyä lukitsemaan omia viestiketjujasi riippuen keskustelufoorumin ylläpitäjältä saamistasi oikeuksista.',
	'HELP_FAQ_FORMATTING_LOCKED_QUESTION'	=> 'Mitä ovat lukitut viestiketjut?',
	'HELP_FAQ_FORMATTING_SMILIES_ANSWER'	=> 'Hymiöt eli tunneikonit ovat pieniä kuvia, joita voidaan käyttää tunteiden ilmaisemiseen lyhyitä koodeja käyttämällä. Esimerkiksi :) tarkoittaa iloista ja :( tarkoittaa surullista. Hymiöiden täysi lista on nähtävillä viestinlähetyslomakkeessa. Älä käytä hymiöitä liikaa, sillä ne voivat tehdä viestistä lukukelvottoman ja valvoja voi poistaa niitä tai viestin kokonaan. Keskustelufoorumin ylläpitäjä on voinut myös määritellä rajan yksittäisen viestin hymiöiden määrälle.',
	'HELP_FAQ_FORMATTING_SMILIES_QUESTION'	=> 'Mitä ovat hymiöt?',
	'HELP_FAQ_FORMATTING_STICKIES_ANSWER'	=> 'Kiinnitetyt viestiketjut näkyvät keskustelualueella tiedotteiden alapuolella ja vain ensimmäisellä sivulla. Ne ovat usein melko tärkeitä, joten sinun tulisi lukea ne aina kun mahdollista. Kuten tiedotteiden ja yleistiedotteiden kanssa, viestiketjujen kiinnittämisen oikeudet määrittelee keskustelufoorumin ylläpitäjä.',
	'HELP_FAQ_FORMATTING_STICKIES_QUESTION'	=> 'Mitä ovat kiinnitetyt viestiketjut?',

	'HELP_FAQ_FRIENDS_BASIC_ANSWER'	=> 'Voit käyttää näitä listoja keskustelufoorumin muiden jäsenten järjestämiseen. Kaverilistallesi lisätyt jäsenet näkyvät käyttäjän hallintapaneelissasi, mikä auttaa näkemään nopeasti, ovatko he paikalla, sekä lähettämään heille yksityisviestejä. Mallineen tuesta riippuen näiden käyttäjien viestit saatetaan myös korostaa. Jos lisäät käyttäjän vihamieslistallesi, kaikki hänen kirjoittamansa viestit piilotetaan oletuksena.',
	'HELP_FAQ_FRIENDS_BASIC_QUESTION'	=> 'Mitä ovat kaveri- ja vihamieslistat?',
	'HELP_FAQ_FRIENDS_MANAGE_ANSWER'	=> 'Voit lisätä käyttäjiä listallesi kahdella tavalla. Jokaisen käyttäjän profiilissa on linkki, jonka kautta voit lisätä hänet joko kaverilistallesi tai vihamieslistallesi. Vaihtoehtoisesti voit lisätä käyttäjiä suoraan käyttäjän hallintapaneelissa syöttämällä heidän käyttäjätunnuksensa. Voit myös poistaa käyttäjiä listaltasi samalta sivulta.',
	'HELP_FAQ_FRIENDS_MANAGE_QUESTION'	=> 'Kuinka voin lisätä käyttäjiä kaveri- tai vihamieslistalleni tai poistaa heitä sieltä?',

	'HELP_FAQ_GROUPS_ADMINISTRATORS_ANSWER'	=> 'Ylläpitäjät ovat jäseniä, joille on annettu korkeimman tason hallinta koko keskustelufoorumiin. Nämä jäsenet voivat hallita kaikkia keskustelufoorumin toiminnan osa-alueita, mukaan lukien oikeuksien asettaminen, porttikiellon antaminen käyttäjille sekä ryhmien ja valvojien luominen yms., riippuen keskustelufoorumin perustajasta ja siitä, mitä oikeuksia hän on antanut muille ylläpitäjille. Heillä saattaa olla myös täydet valvojan oikeudet kaikilla keskustelualueilla, riippuen perustajan määrittelemistä asetuksista.',
	'HELP_FAQ_GROUPS_ADMINISTRATORS_QUESTION'	=> 'Mitä ovat ylläpitäjät?',
	'HELP_FAQ_GROUPS_COLORS_ANSWER'	=> 'Keskustelufoorumin ylläpitäjä voi määritellä tietyn ryhmän jäsenille värin, joka helpottaa kyseisen ryhmän jäsenten tunnistamista.',
	'HELP_FAQ_GROUPS_COLORS_QUESTION'	=> 'Miksi jotkut ryhmät näkyvät eri väreillä?',
	'HELP_FAQ_GROUPS_DEFAULT_ANSWER'	=> 'Jos olet useamman kuin yhden ryhmän jäsen, oletusryhmääsi käytetään määriteltäessä sinun kohdallasi käytettävää ryhmäväriä ja ryhmän arvonimeä. Keskustelufoorumin ylläpitäjä saattaa antaa sinulle oikeuden vaihtaa oletusryhmääsi käyttäjän hallintapaneelissa.',
	'HELP_FAQ_GROUPS_DEFAULT_QUESTION'	=> 'Mikä on ”oletusryhmä”?',
	'HELP_FAQ_GROUPS_MODERATORS_ANSWER'	=> 'Valvojat ovat henkilöitä (tai henkilöryhmiä), jotka huolehtivat keskustelualueista päivittäin. Heillä on valta muokata ja poistaa viestejä sekä lukita viestiketjuja, poistaa niiden lukituksen ja siirtää, poistaa ja jakaa viestiketjuja niillä keskustelualueilla, joita he valvovat. Yleensä valvojat ovat paikalla estämässä aiheesta poikkeamista tai loukkaavan ja hyvien tapojen vastaisen materiaalin lähettämistä.',
	'HELP_FAQ_GROUPS_MODERATORS_QUESTION'	=> 'Mitä ovat valvojat?',
	'HELP_FAQ_GROUPS_TEAM_ANSWER'	=> 'Tämä sivu näyttää sinulle listan keskustelufoorumin henkilökunnasta, mukaan lukien ylläpitäjät ja valvojat sekä muut tiedot, kuten keskustelualueet, joita he valvovat.',
	'HELP_FAQ_GROUPS_TEAM_QUESTION'	=> 'Mikä on ”Tiimi”-linkki?',
	'HELP_FAQ_GROUPS_USERGROUPS_ANSWER'	=> 'Ryhmät ovat käyttäjien ryhmiä, jotka jakavat yhteisön hallittaviin osiin, joiden kanssa keskustelufoorumin ylläpitäjät voivat toimia. Jokainen käyttäjä voi kuulua useisiin ryhmiin ja jokaiselle ryhmälle voidaan määritellä yksilölliset oikeudet. Tämä tarjoaa ylläpitäjille helpon tavan muuttaa usean käyttäjän oikeuksia kerralla, kuten muuttaa valvojien oikeuksia tai antaa käyttäjille pääsyn yksityiselle keskustelualueelle.',
	'HELP_FAQ_GROUPS_USERGROUPS_JOIN_ANSWER'	=> 'Voit nähdä kaikki ryhmät ”Ryhmät”-linkin kautta käyttäjän hallintapaneelissa. Jos haluat liittyä yhteen, napsauta vastaavaa painiketta. Kaikissa ryhmissä ei kuitenkaan ole vapaata pääsyä. Jotkut ryhmät vaativat hyväksynnän, ennen kuin voit liittyä. Jotkut voivat olla suljettuja ja joissakin voi olla jopa piilotettuja jäsenyyksiä. Jos ryhmä on avoin, voit liittyä siihen napsauttamalla painiketta. Jos ryhmä vaatii hyväksynnän liittymistä varten, voit pyytää liittymislupaa napsauttamalla painiketta. Ryhmän johtajan täytyy hyväksyä pyyntösi ja hän saattaa kysyä, miksi haluat liittyä ryhmään. Älä häiriköi ryhmän johtajaa, jos hän ei hyväksy pyyntöäsi. Hänellä on syynsä.',
	'HELP_FAQ_GROUPS_USERGROUPS_JOIN_QUESTION'	=> 'Missä ovat ryhmät ja miten liityn sellaiseen?',
	'HELP_FAQ_GROUPS_USERGROUPS_LEAD_ANSWER'	=> 'Ryhmän johtaja on yleensä määritelty, kun keskustelufoorumin ylläpitäjä on alun perin luonut ryhmät. Jos haluat luoda ryhmän, ensimmäisen yhteyshenkilösi tulisi olla ylläpitäjä. Kokeile yksityisviestin lähettämistä.',
	'HELP_FAQ_GROUPS_USERGROUPS_LEAD_QUESTION'	=> 'Miten pääsen ryhmän johtajaksi?',
	'HELP_FAQ_GROUPS_USERGROUPS_QUESTION'	=> 'Mitä ovat ryhmät?',

	'HELP_FAQ_ISSUES_ADMIN_ANSWER'	=> 'Kaikki keskustelufoorumin käyttäjät voivat käyttää ”Viesti ylläpidolle” -lomaketta, jos keskustelufoorumin ylläpitäjä on ottanut tämän vaihtoehdon käyttöön.<br />Keskustelufoorumin jäsenet voivat käyttää myös ”Tiimi”-linkkiä.',
	'HELP_FAQ_ISSUES_ADMIN_QUESTION'	=> 'Kuinka otan yhteyttä keskustelufoorumin ylläpitäjään?',
	'HELP_FAQ_ISSUES_FEATURE_ANSWER'	=> 'Tämä ohjelmisto on phpBB Limitedin kirjoittama ja lisensoima. Jos uskot, että ominaisuus tulisi lisätä, vieraile <a href="https://www.phpbb.com/ideas/">phpBB-ideakeskuksessa</a>, jossa voit äänestää olemassa olevia ideoita tai lähettää uuden.',
	'HELP_FAQ_ISSUES_FEATURE_QUESTION'	=> 'Miksi ominaisuutta X ei ole saatavilla?',
	'HELP_FAQ_ISSUES_LEGAL_ANSWER'	=> 'Kuka tahansa ”Tiimi”-sivulla mainituista ylläpitäjistä on todennäköisesti sopiva yhteyshenkilö valituksillesi. Jos et tätä kautta saa vastausta, sinun kannattaa ottaa yhteyttä verkkotunnuksen omistajaan (tee <a href="http://www.google.com/search?q=whois">whois-kysely</a>) tai, jos foorumi toimii ilmaispalvelussa (esim. Yahoo!, free.fr, f2s.com, jne.), kyseisen palvelun ylläpitoon tai väärinkäytöksistä vastaavaan osastoon. Huomaa, että phpBB Limitedillä <strong>ei ole lainkaan toimivaltaa</strong> ja sitä ei voida pitää vastuussa siitä, miten, missä tai kenen toimesta tätä keskustelufoorumia käytetään. Älä ota yhteyttä phpBB Limitediin missään lakiasioissa (esim. lopettamiskehotukset, vastuukysymykset tai kunnianloukkaukset), jotka <strong>eivät liity suoraan</strong> phpBB.com-sivustoon tai pelkkään phpBB-sovellukseen itseensä. Jos lähetät phpBB Limitedille sähköpostia <strong>kolmansien osapuolten</strong> tavasta käyttää tätä sovellusta, voit odottaa joko niukkasanaista vastausta tai ettet saa vastausta lainkaan.',
	'HELP_FAQ_ISSUES_LEGAL_QUESTION'	=> 'Keneen minun tulee olla yhteydessä väärinkäytöstapauksissa tai lakiasioissa tähän keskustelufoorumiin liittyen?',
	'HELP_FAQ_ISSUES_WHOIS_PHPBB_ANSWER'	=> 'Tämän sovelluksen (sen muokkaamattomassa muodossa) on tuottanut ja julkaissut <a href="https://www.phpbb.com/">phpBB Limited</a>, joka myös omistaa sen tekijänoikeudet. Sovellus on julkaistu GNU General Public License -lisenssin version 2 (GPL-2.0) alaisena, ja sitä saa levittää vapaasti. Katso <a href="https://www.phpbb.com/about/">Tietoja phpBB:stä</a> saadaksesi lisätietoja.',
	'HELP_FAQ_ISSUES_WHOIS_PHPBB_QUESTION'	=> 'Kuka kirjoitti tämän foorumisovelluksen?',

	'HELP_FAQ_LOGIN_AUTO_LOGOUT_ANSWER'	=> 'Jos et valitse <em>Muista minut</em> -valintaruutua kirjautuessasi, keskustelufoorumi pitää sinut kirjautuneena vain ennalta määritellyn ajan. Tämä estää muita väärinkäyttämästä tiliäsi. Pysyäksesi kirjautuneena, valitse <em>Muista minut</em> -valinta kirjautuessasi. Tämä ei ole suositeltavaa, jos käytät foorumia jaetulta koneelta, esim. kirjastossa, nettikahvilassa tai koulun tietokoneluokassa. Jos et näe tätä valintaa, keskustelufoorumin ylläpitäjä on poistanut tämän toiminnon käytöstä.',
	'HELP_FAQ_LOGIN_AUTO_LOGOUT_QUESTION'	=> 'Miksi minut kirjataan ulos automaattisesti?',
	'HELP_FAQ_LOGIN_CANNOT_LOGIN_ANSWER'	=> 'Tämän tapahtumiseen on useita syitä. Varmista ensin, että käyttäjätunnuksesi ja salasanasi ovat oikein. Jos ne ovat, ota yhteyttä keskustelufoorumin ylläpitäjään varmistaaksesi, että sinulla ei ole porttikieltoja. On myös mahdollista, että sivuston asetuksissa on virhe, jonka omistajan pitää korjata.',
	'HELP_FAQ_LOGIN_CANNOT_LOGIN_ANYMORE_ANSWER'	=> 'On mahdollista, että ylläpitäjä on poistanut käyttäjätilisi aktivoinnin tai poistanut tilisi kokonaan jostain syystä. Monet keskustelufoorumit myös poistavat määräajoin tietokannan koon pienentämiseksi käyttäjiä, jotka eivät ole kirjoittaneet pitkään aikaan. Jos näin on käynyt, yritä rekisteröityä uudelleen ja osallistu keskusteluun aktiivisemmin.',
	'HELP_FAQ_LOGIN_CANNOT_LOGIN_ANYMORE_QUESTION'	=> 'Rekisteröidyin joskus aiemmin, mutta en voi enää kirjautua sisään?!',
	'HELP_FAQ_LOGIN_CANNOT_LOGIN_QUESTION'	=> 'Miksi en voi kirjautua sisään?',
	'HELP_FAQ_LOGIN_CANNOT_REGISTER_ANSWER'	=> 'On mahdollista, että keskustelufoorumin ylläpitäjä on poistanut rekisteröitymisen käytöstä estääkseen uusia vierailijoita rekisteröitymästä. Foorumin ylläpitäjä on voinut myös asettaa porttikiellon IP-osoitteellesi tai estää valitsemasi käyttäjätunnuksen rekisteröinnin. Ota yhteyttä foorumin ylläpitäjään saadaksesi apua.',
	'HELP_FAQ_LOGIN_CANNOT_REGISTER_QUESTION'	=> 'Miksi en voi rekisteröityä?',
	'HELP_FAQ_LOGIN_COPPA_ANSWER'	=> 'COPPA eli Children’s Online Privacy Protection Act of 1998 on yhdysvaltalainen laki, joka vaatii kaikkia verkkosivustoja, jotka voivat kerätä tietoja alle 13-vuotiailta, hankkimaan huoltajan kirjallisen suostumuksen tai muulla tavalla annetun huoltajan hyväksynnän alle 13-vuotiaan henkilötietojen keräämiseen. Jos olet epävarma, koskeeko tämä sinua rekisteröityvänä käyttäjänä tai verkkosivustoa, jolle olet rekisteröitymässä, ota yhteyttä oikeudelliseen neuvonantajaan saadaksesi apua. Huomaa, että phpBB Limited ja tämän keskustelufoorumin omistajat eivät voi antaa lakineuvontaa ja eivät ole yhteyshenkilöitä minkäänlaisissa lakiasioissa, lukuun ottamatta kysymystä ”Keneen minun tulee olla yhteydessä väärinkäytöstapauksissa tai lakiasioissa tähän keskustelufoorumiin liittyen?”.',
	'HELP_FAQ_LOGIN_COPPA_QUESTION'	=> 'Mikä on COPPA?',
	'HELP_FAQ_LOGIN_DELETE_COOKIES_ANSWER'	=> '”Poista evästeet” poistaa evästeet, jotka ovat phpBB:n luomia. Ne tunnistavat sinut ja pitävät sinut kirjautuneena keskustelufoorumille. Evästeet tarjoavat myös toimintoja, kuten luettujen viestien seurantaa, jos keskustelufoorumin ylläpitäjä on ottanut ne käyttöön. Jos sinulla on ongelmia sisään- tai uloskirjautumisen kanssa, keskustelufoorumin evästeiden poistaminen voi auttaa.',
	'HELP_FAQ_LOGIN_DELETE_COOKIES_QUESTION'	=> 'Mitä ”Poista evästeet” tekee?',
	'HELP_FAQ_LOGIN_LOST_PASSWORD_ANSWER'	=> 'Älä panikoi! Vaikka salasanaasi ei voida palauttaa, se voidaan helposti nollata. Käy kirjautumissivulla ja napsauta <em>Unohdin salasanani</em>. Seuraa ohjeita, niin pystyt pian kirjautumaan uudelleen.<br />Jos et kuitenkaan pysty nollaamaan salasanaasi, ota yhteyttä keskustelufoorumin ylläpitäjään.',
	'HELP_FAQ_LOGIN_LOST_PASSWORD_QUESTION'	=> 'Olen hukannut salasanani!',
	'HELP_FAQ_LOGIN_REGISTER_ANSWER'	=> 'Ei välttämättä. Keskustelufoorumin ylläpitäjä päättää, tarvitaanko viestien kirjoittamiseen rekisteröitymistä. Rekisteröityminen voi kuitenkin antaa sinulle lisää ominaisuuksia käyttöön, jotka eivät ole vierailijoiden käytettävissä. Näitä ovat mm. avatar-kuvan määrittely, yksityisviestit, sähköpostien lähettäminen muille käyttäjille, ryhmien jäsenyys jne. Siihen menee aikaa vain muutamia hetkiä, joten se on suositeltavaa.',
	'HELP_FAQ_LOGIN_REGISTER_CONFIRM_ANSWER'	=> 'Tarkista ensin käyttäjätunnuksesi ja salasanasi. Jos ne ovat oikein, yksi kahdesta asiasta on saattanut tapahtua. Jos COPPA-tuki on käytössä ja määrittelit olevasi alle 13-vuotias rekisteröityessäsi, sinun tulee seurata saamiasi ohjeita. Jotkut keskustelufoorumit vaativat myös, että joko sinä itse tai ylläpitäjä aktivoi uuden tilin, ennen kuin voit kirjautua sisään. Tämä tieto kerrottiin rekisteröitymisen yhteydessä. Jos sinulle lähetettiin sähköpostia, seuraa ohjeita. Jos et saanut sähköpostia, olet saattanut antaa virheellisen sähköpostiosoitteen tai sähköpostit ovat saattaneet jäädä roskapostisuodattimeen. Jos olet varma, että antamasi sähköpostiosoite oli oikein, yritä ottaa yhteyttä ylläpitäjään.',
	'HELP_FAQ_LOGIN_REGISTER_CONFIRM_QUESTION'	=> 'Rekisteröidyin, mutta en voi kirjautua!',
	'HELP_FAQ_LOGIN_REGISTER_QUESTION'	=> 'Miksi minun pitää rekisteröityä?',

	'HELP_FAQ_PMS_CANNOT_SEND_ANSWER'	=> 'Tähän on kolme mahdollista syytä: et ole rekisteröitynyt ja/tai kirjautunut sisään, keskustelufoorumin ylläpitäjä on poistanut yksityisviestit käytöstä koko keskustelufoorumilta tai foorumin ylläpitäjä on estänyt sinua lähettämästä yksityisviestejä. Ota yhteyttä foorumin ylläpitäjään saadaksesi lisätietoja.',
	'HELP_FAQ_PMS_CANNOT_SEND_QUESTION'	=> 'En voi lähettää yksityisviestejä!',
	'HELP_FAQ_PMS_SPAM_ANSWER'	=> 'Olemme pahoillamme siitä. Tämän keskustelufoorumin sähköpostilomake sisältää suojauksia, joiden avulla yritetään jäljittää tällaisia viestejä lähettäviä käyttäjiä, joten lähetä keskustelufoorumin ylläpitäjälle täydellinen kopio saamastasi sähköpostista. On tärkeää, että kopiossa ovat mukana sähköpostin otsaketiedot, joista näkyvät viestin lähettäjän tiedot. Foorumin ylläpitäjä voi sitten toimia tarpeen mukaan.',
	'HELP_FAQ_PMS_SPAM_QUESTION'	=> 'Olen saanut roskapostia tai väärinkäytöksiä sisältävän sähköpostin tämän keskustelufoorumin käyttäjältä!',
	'HELP_FAQ_PMS_UNWANTED_ANSWER'	=> 'Voit automaattisesti poistaa yksityisviestit tietyltä käyttäjältä käyttämällä käyttäjän hallintapaneelin viestisääntöjä. Jos saat väärinkäytöksiä sisältäviä viestejä tietyltä käyttäjältä, voit raportoida viestit valvojille. Heillä on oikeudet estää käyttäjiä lähettämästä yksityisviestejä.',
	'HELP_FAQ_PMS_UNWANTED_QUESTION'	=> 'Saan yksityisviestejä, joita en halua!',

	'HELP_FAQ_POSTING_BUMP_ANSWER'	=> 'Napsauttamalla ”Tönäise viestiketjua” -linkkiä, kun katselet viestiketjua, voit ”tönäistä” sen keskustelualueen ensimmäisen sivun yläosaan. Jos et näe tätä, viestiketjujen tönäiseminen on voitu poistaa käytöstä tai tönäisyjen välillä vaadittu aika ei ole vielä kulunut. On myös mahdollista nostaa viestiketjua vastaamalla siihen, mutta varmista, että noudatat keskustelufoorumin sääntöjä, jos päätät tehdä niin.',
	'HELP_FAQ_POSTING_BUMP_QUESTION'	=> 'Miten tönäisen viestiketjuani?',
	'HELP_FAQ_POSTING_CREATE_ANSWER'	=> 'Aloittaaksesi uuden viestiketjun keskustelualueella napsauta ”Uusi viestiketju”. Vastataksesi viestiketjuun napsauta ”Vastaa viestiketjuun”. Viestien kirjoittaminen voi vaatia rekisteröitymisen. Lista oikeuksistasi kullakin keskustelualueella on nähtävillä keskustelualueen ja viestiketjun näkymien alalaidassa. Esimerkiksi: ”Voit aloittaa uusia viestiketjuja tällä alueella”, ”Voit lähettää liitetiedostoja tällä alueella” jne.',
	'HELP_FAQ_POSTING_CREATE_QUESTION'	=> 'Miten luon uuden viestiketjun tai lähetän vastauksen?',
	'HELP_FAQ_POSTING_DRAFT_ANSWER'	=> 'Tämän avulla on mahdollista tallentaa luonnoksia, jotka voit kirjoittaa loppuun ja lähettää myöhemmin. Avataksesi tallennetun luonnoksen, vieraile käyttäjän hallintapaneelissa.',
	'HELP_FAQ_POSTING_DRAFT_QUESTION'	=> 'Mitä ”Tallenna luonnos” -painike viestin kirjoittamisessa tekee?',
	'HELP_FAQ_POSTING_EDIT_DELETE_ANSWER'	=> 'Jos et ole keskustelufoorumin ylläpitäjä tai valvoja, voit muokata tai poistaa vain omia viestejäsi. Voit muokata viestiä napsauttamalla muokkaa-painiketta haluamassasi viestissä. Joskus painike toimii vain tietyn ajan viestin luomisen jälkeen. Jos joku on jo vastannut viestiin, löydät viestiketjuun palatessasi pienen tekstin viestisi alla, joka kertoo viestin muokkauskertojen lukumäärän ja muokkausajan. Tämä näkyy vain, jos joku on vastannut viestiin. Se ei näy, jos valvoja tai ylläpitäjä muokkaa viestiä, mutta he saattavat jättää pienen huomautuksen viestin muokkaamisen syistä niin halutessaan. Huomaa, että normaalit käyttäjät eivät voi poistaa viestejä, jos niihin on joku vastannut.',
	'HELP_FAQ_POSTING_EDIT_DELETE_QUESTION'	=> 'Miten muokkaan tai poistan viestejä?',
	'HELP_FAQ_POSTING_FORUM_RESTRICTED_ANSWER'	=> 'Jotkin keskustelualueet saattavat olla rajattuja vain tietyille käyttäjille tai ryhmille. Keskustelualueen katseleminen, lukeminen, viestien kirjoittaminen tai muiden toimintojen tekeminen saattaa vaatia erikoisoikeuksia. Jos haluat pääsyn, ota yhteyttä valvojaan tai keskustelufoorumin ylläpitäjään.',
	'HELP_FAQ_POSTING_FORUM_RESTRICTED_QUESTION'	=> 'Miksi en pääse keskustelualueelle?',
	'HELP_FAQ_POSTING_NO_ATTACHMENTS_ANSWER'	=> 'Liitetiedostojen oikeudet annetaan keskustelualue-, ryhmä- tai käyttäjäkohtaisesti. Keskustelufoorumin ylläpitäjä ei välttämättä ole sallinut liitetiedostojen lisäämistä keskustelualueella, jolle kirjoitat, tai vain tietyt ryhmät saattavat pystyä lisäämään liitetiedostoja. Ota yhteyttä keskustelufoorumin ylläpitäjään, jos et tiedä, miksi et voi lisätä liitetiedostoja.',
	'HELP_FAQ_POSTING_NO_ATTACHMENTS_QUESTION'	=> 'Miksi en voi liittää tiedostoja?',
	'HELP_FAQ_POSTING_POLL_ADD_ANSWER'	=> 'Äänestyksen vaihtoehtojen enimmäismäärän on määritellyt keskustelufoorumin ylläpitäjä. Jos tarvitset äänestykseesi enemmän vaihtoehtoja kuin on sallittu, ota yhteyttä keskustelufoorumin ylläpitäjään.',
	'HELP_FAQ_POSTING_POLL_ADD_QUESTION'	=> 'Miksi en voi lisätä äänestykseen enempää vaihtoehtoja?',
	'HELP_FAQ_POSTING_POLL_CREATE_ANSWER'	=> 'Kun kirjoitat uutta viestiketjua tai muokkaat viestiketjun ensimmäistä viestiä, napsauta ”Luo äänestys” -välilehteä viestilomakkeen alapuolella. Jos et näe tätä välilehteä, sinulla ei ole tarvittavia oikeuksia äänestysten luomiseen. Syötä otsikko ja ainakin kaksi vaihtoehtoa niille varattuihin kenttiin. Varmista, että jokainen vaihtoehto on omalla rivillään tekstikentässä. Voit myös määritellä kohdassa ”Kuinka monta vaihtoehtoa käyttäjä voi valita”, kuinka monta vaihtoehtoa käyttäjät voivat valita äänestäessään, sekä äänestyksen keston päivinä (0 kestää loputtomasti) ja viimeisenä voit antaa käyttäjille mahdollisuuden muuttaa ääntään.',
	'HELP_FAQ_POSTING_POLL_CREATE_QUESTION'	=> 'Kuinka luon äänestyksen?',
	'HELP_FAQ_POSTING_POLL_EDIT_ANSWER'	=> 'Kuten viestien kanssa, äänestyksiä voi muokata vain alkuperäinen kirjoittaja, valvoja tai ylläpitäjä. Muokataksesi äänestystä, muokkaa ensimmäistä viestiä viestiketjussa. Äänestys on aina kytketty viestiketjun ensimmäiseen viestiin. Jos kukaan ei ole vielä äänestänyt, käyttäjät voivat poistaa äänestyksen tai muokata mitä tahansa äänestysvaihtoehtoa. Jos käyttäjät ovat kuitenkin jo äänestäneet, vain valvojat tai ylläpitäjät voivat muokata tai poistaa sen. Tämä estää äänestysvaihtoehtojen vaihtamisen kesken äänestyksen.',
	'HELP_FAQ_POSTING_POLL_EDIT_QUESTION'	=> 'Kuinka muokkaan tai poistan äänestyksen?',
	'HELP_FAQ_POSTING_QUEUE_ANSWER'	=> 'Keskustelufoorumin ylläpitäjä on voinut päättää, että viestit keskustelualueelle, jolle kirjoitat, tulee tarkistaa ennen kuin ne julkaistaan. On myös mahdollista, että ylläpitäjä on siirtänyt sinut ryhmään, jonka viestit tarkistetaan ennen julkaisua. Ota yhteyttä keskustelufoorumin ylläpitäjään saadaksesi lisätietoja.',
	'HELP_FAQ_POSTING_QUEUE_QUESTION'	=> 'Miksi minun viestini tarvitsee hyväksynnän?',
	'HELP_FAQ_POSTING_REPORT_ANSWER'	=> 'Jos keskustelufoorumin ylläpitäjä on sallinut sen, sinun pitäisi nähdä raportointipainike sen viestin yhteydessä, jonka haluat raportoida. Tämän napsauttaminen vie sinut viestin raportoinnin vaiheiden läpi.',
	'HELP_FAQ_POSTING_REPORT_QUESTION'	=> 'Miten raportoin viestin valvojalle?',
	'HELP_FAQ_POSTING_SIGNATURE_ANSWER'	=> 'Lisätäksesi allekirjoituksen viestiisi, sinun täytyy ensin luoda sellainen käyttäjän hallintapaneelissa. Kun olet luonut sellaisen, voit valita <em>Lisää allekirjoitus</em> -valinnan viestin kirjoituslomakkeessa. Voit myös lisätä allekirjoituksen automaattisesti aina kaikkiin viesteihisi tekemällä valinnan käyttäjän hallintapaneelissa. Jos teet niin, voit silti estää allekirjoituksen liittämisen yksittäiseen viestiin poistamalla valinnan viestinkirjoituslomakkeessa.',
	'HELP_FAQ_POSTING_SIGNATURE_QUESTION'	=> 'Miten liitän allekirjoituksen viestiini?',
	'HELP_FAQ_POSTING_WARNING_ANSWER'	=> 'Jokaisella keskustelufoorumin ylläpitäjällä on omat säännöt sivustolleen. Jos olet rikkonut sääntöä, voit saada varoituksen. Huomioi, että tämä on foorumin ylläpitäjän päätös ja phpBB Limitedillä ei ole sivustolla annettavien varoitusten kanssa mitään tekemistä. Ota yhteyttä foorumin ylläpitäjään, jos olet epävarma annetun varoituksen syystä.',
	'HELP_FAQ_POSTING_WARNING_QUESTION'	=> 'Miksi sain varoituksen?',

	'HELP_FAQ_SEARCH_BLANK_ANSWER'	=> 'Hakusi palautti liian monta tulosta ja palvelin ei pystynyt käsittelemään niitä. Käytä ”Tarkennettua hakua” ja ole tarkempi hakuehdoissa ja keskustelualueissa, joilta etsit.',
	'HELP_FAQ_SEARCH_BLANK_QUESTION'	=> 'Miksi haku johti tyhjään sivuun!?',
	'HELP_FAQ_SEARCH_FORUM_ANSWER'	=> 'Syötä hakutermi hakukenttään, joka sijaitsee etusivulla, keskustelualueen tai viestiketjun sivulla. Tarkennettuun hakuun pääset napsauttamalla ”Tarkennettu haku” -linkkiä, joka on saatavilla jokaisella sivulla. Haun sijainti voi riippua käyttämästäsi tyylistä.',
	'HELP_FAQ_SEARCH_FORUM_QUESTION'	=> 'Miten etsin keskustelualueelta tai keskustelualueilta?',
	'HELP_FAQ_SEARCH_MEMBERS_ANSWER'	=> 'Vieraile ”Jäsenet”-sivulla ja napsauta ”Etsi jäsen” -linkkiä.',
	'HELP_FAQ_SEARCH_MEMBERS_QUESTION'	=> 'Miten etsin jäseniä?',
	'HELP_FAQ_SEARCH_NO_RESULT_ANSWER'	=> 'Hakusi oli todennäköisesti liian epämääräinen ja sisälsi useita yleisiä termejä, joita phpBB ei ole indeksoinut. Ole tarkempi ja käytä Tarkennetun haun valintoja.',
	'HELP_FAQ_SEARCH_NO_RESULT_QUESTION'	=> 'Miksi hakuni ei löytänyt mitään?',
	'HELP_FAQ_SEARCH_OWN_ANSWER'	=> 'Omat viestisi näet napsauttamalla ”Katso omia viestejäsi” -linkkiä käyttäjän hallintapaneelissa tai napsauttamalla ”Etsi käyttäjän viesteistä” -linkkiä omalla profiilisivullasi tai napsauttamalla ”Pikalinkit”-valikkoa keskustelufoorumin ylälaidassa. Etsiäksesi omia viestiketjujasi, käytä tarkennettua hakua ja täytä sen hakuehdot haluamallasi tavalla.',
	'HELP_FAQ_SEARCH_OWN_QUESTION'	=> 'Miten löydän omat viestini ja viestiketjuni?',

	'HELP_FAQ_USERSETTINGS_AVATAR_ANSWER'	=> 'Viestejä katsottaessa käyttäjätunnuksen vieressä saattaa näkyä kaksi kuvaa. Yksi niistä voi olla arvonimeesi liitetty kuva esimerkiksi tähtien, laatikoiden tai pisteiden muodossa viestimäärästäsi tai asemastasi keskustelufoorumilla riippuen. Toinen, yleensä isompi kuva on avatar, joka on tavallisesti yksilöllinen tai henkilökohtainen jokaiselle käyttäjälle.',
	'HELP_FAQ_USERSETTINGS_AVATAR_DISPLAY_ANSWER'	=> 'Käyttäjän hallintapaneelissa, ”Profiili”-kohdan alla, voit lisätä avatarin jollakin neljästä tavasta: Gravatarin kautta, galleriasta, käyttämällä kuvaa toisesta osoitteesta tai lataamalla kuvan. Keskustelufoorumin ylläpitäjä päättää, otetaanko avatarit käyttöön, ja valitsee, mitkä avatarien käyttöönottotavat sallitaan. Jos et voi käyttää avatareja, ota yhteyttä keskustelufoorumin ylläpitäjään.',
	'HELP_FAQ_USERSETTINGS_AVATAR_DISPLAY_QUESTION'	=> 'Miten asetan avatarin?',
	'HELP_FAQ_USERSETTINGS_AVATAR_QUESTION'	=> 'Mitä kuvia on käyttäjätunnukseni vieressä?',
	'HELP_FAQ_USERSETTINGS_CHANGE_SETTINGS_ANSWER'	=> 'Jos olet rekisteröitynyt käyttäjä, kaikki asetuksesi tallennetaan keskustelufoorumin tietokantaan. Muokataksesi niitä, vieraile käyttäjän hallintapaneelissa, johon vievä linkki löytyy yleensä napsauttamalla käyttäjätunnustasi keskustelufoorumin sivujen ylälaidassa. Tätä kautta voit muokata asetuksiasi ja valintojasi.',
	'HELP_FAQ_USERSETTINGS_CHANGE_SETTINGS_QUESTION'	=> 'Miten muutan asetuksiani?',
	'HELP_FAQ_USERSETTINGS_EMAIL_LOGIN_ANSWER'	=> 'Vain rekisteröityneet käyttäjät voivat lähettää sähköpostia muille käyttäjille sisäänrakennetulla sähköpostilomakkeella ja vain, jos ylläpitäjä on ottanut tämän ominaisuuden käyttöön. Kirjautuminen vaaditaan, jotta tunnistautumattomat käyttäjät eivät voisi väärinkäyttää sähköpostijärjestelmää.',
	'HELP_FAQ_USERSETTINGS_EMAIL_LOGIN_QUESTION'	=> 'Kun napsautan käyttäjän sähköpostilinkkiä, minua pyydetään kirjautumaan sisään?',
	'HELP_FAQ_USERSETTINGS_HIDE_ONLINE_ANSWER'	=> 'Käyttäjän hallintapaneelissa, ”Keskustelufoorumin asetukset” -välilehdellä, löydät mahdollisuuden valita <em>Piilota paikallaolo</em>. Ottamalla tämän asetuksen käyttöön näyt vain ylläpitäjille, valvojille ja itsellesi. Sinut lasketaan piilossa oleviin käyttäjiin.',
	'HELP_FAQ_USERSETTINGS_HIDE_ONLINE_QUESTION'	=> 'Kuinka estän käyttäjätunnukseni näkymisen paikalla olevien käyttäjien luettelossa?',
	'HELP_FAQ_USERSETTINGS_LANGUAGE_ANSWER'	=> 'Joko ylläpitäjä ei ole asentanut kielellesi kielipakettia tai kukaan ei ole kääntänyt tätä keskustelufoorumia kielellesi. Kysy keskustelufoorumin ylläpitäjältä, voisiko hän asentaa tarvitsemasi kielipaketin. Jos kielipakettia ei ole olemassa, voit luoda uuden käännöksen. Lisätietoja löytyy <a href="https://www.phpbb.com/">phpBB</a>&reg;:n sivuilta.',
	'HELP_FAQ_USERSETTINGS_LANGUAGE_QUESTION'	=> 'Kieleni ei ole valittavana!',
	'HELP_FAQ_USERSETTINGS_RANK_ANSWER'	=> 'Arvonimet, jotka näkyvät käyttäjätunnuksesi alla, osoittavat kirjoittamiesi viestien määrän tai tietyt käyttäjät, kuten ylläpitäjät tai valvojat. Yleensä et voi vaihtaa minkään arvonimen tekstiä, sillä nämä ovat ylläpitäjän määrittelemiä. Älä kirjoita viestejä vain parantaaksesi arvonimeäsi. Useimmat keskustelufoorumit eivät siedä tätä ja valvojat tai ylläpitäjät voivat yksinkertaisesti pienentää viestimääräsi.',
	'HELP_FAQ_USERSETTINGS_RANK_QUESTION'	=> 'Mikä on arvonimi ja miten vaihdan sen?',
	'HELP_FAQ_USERSETTINGS_SERVERTIME_ANSWER'	=> 'Jos olet varmasti valinnut oikean aikavyöhykkeen ja aika on silti väärin, on palvelimen kellonaika väärin. Ilmoita asiasta ylläpitäjälle, jotta hän voi korjata ongelman.',
	'HELP_FAQ_USERSETTINGS_SERVERTIME_QUESTION'	=> 'Vaihdoin aikavyöhykkeen ja kellonaika on silti väärin!',
	'HELP_FAQ_USERSETTINGS_TIMEZONE_ANSWER'	=> 'On mahdollista, että näytetty aika on eri aikavyöhykkeeltä kuin se, jossa itse olet. Tässä tapauksessa valitse käyttäjän hallintapaneelista oma aikavyöhykkeesi, esim. Lontoo, Pariisi, New York, Sydney, jne. Huomaathan, että aikavyöhykkeen vaihtaminen, kuten useimmat muutkin asetukset, on mahdollista vain rekisteröityneille käyttäjille. Jos et ole rekisteröitynyt, tämä on hyvä aika tehdä niin.',
	'HELP_FAQ_USERSETTINGS_TIMEZONE_QUESTION'	=> 'Ajat ovat väärin!',
));
