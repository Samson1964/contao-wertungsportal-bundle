<?php

/**
 * Contao Open Source CMS
 * Copyright (C) 2005-2024 Leo Feyer
 *
 * @link http://www.contao.org
 * @license http://www.gnu.org/licenses/lgpl-3.0.html LGPL
 */

namespace Schachbulle\ContaoWertungsportalBundle\Helper;

class Helper extends \Contao\Frontend
{
	/**
	 * Mindestlänge des Nachnamens für die örtliche Spielersuche. Kürzere
	 * Nachnamen fragt Spieler.php ohne Vornamen bei nu an und filtert den
	 * Vornamen selbst (siehe filterVornamenAnfang)
	 */
	const KURZER_NACHNAME = 3;

	/**
	 * Verbände, die bei nu nicht unter ihrer rechnerischen Kennziffer stehen
	 * (ab 1.64.3). Die Verbandsnavigation führt den DBSB als „L00" und die
	 * Schwalbe als „M00"; einen Eintrag L0000/M0000 gibt es aber weder in der
	 * Vereinsliste von nu noch im Vereinsbestand — dort heißen beide L0001
	 * und M0001 (nu führt sie als Vereine mit Mitgliedern). Unter diesen
	 * Kennziffern stehen deshalb Name und Wertungsreferent.
	 */
	const SONDERVERBAENDE = array('L0000' => 'L0001', 'M0000' => 'M0001');

	/**
	 * Current object instance
	 * @var object
	 */
	protected static $instance = null;
	protected static $countries =
	[
		[ 'name' => 'Afghanistan', 'alpha2' => 'AF', 'alpha3' => 'AFG', 'numeric' => '004', 'tld' => '.af', 'ioc' => 'AFG' ],
		[ 'name' => 'Ägypten', 'alpha2' => 'EG', 'alpha3' => 'EGY', 'numeric' => '818', 'tld' => '.eg', 'ioc' => 'EGY' ],
		[ 'name' => 'Åland', 'alpha2' => 'AX', 'alpha3' => 'ALA', 'numeric' => '248', 'tld' => '.ax', 'ioc' => '' ],
		[ 'name' => 'Albanien', 'alpha2' => 'AL', 'alpha3' => 'ALB', 'numeric' => '008', 'tld' => '.al', 'ioc' => 'ALB' ],
		[ 'name' => 'Algerien', 'alpha2' => 'DZ', 'alpha3' => 'DZA', 'numeric' => '012', 'tld' => '.dz', 'ioc' => 'ALG' ],
		[ 'name' => 'Amerikanisch-Samoa', 'alpha2' => 'AS', 'alpha3' => 'ASM', 'numeric' => '016', 'tld' => '.as', 'ioc' => 'ASA' ],
		[ 'name' => 'Amerikanische Jungferninseln', 'alpha2' => 'VI', 'alpha3' => 'VIR', 'numeric' => '850', 'tld' => '.vi', 'ioc' => 'ISV' ],
		[ 'name' => 'Andorra', 'alpha2' => 'AD', 'alpha3' => 'AND', 'numeric' => '020', 'tld' => '.ad', 'ioc' => 'AND' ],
		[ 'name' => 'Angola', 'alpha2' => 'AO', 'alpha3' => 'AGO', 'numeric' => '024', 'tld' => '.ao', 'ioc' => 'ANG' ],
		[ 'name' => 'Anguilla', 'alpha2' => 'AI', 'alpha3' => 'AIA', 'numeric' => '660', 'tld' => '.ai', 'ioc' => '' ],
		[ 'name' => 'Antarktika', 'alpha2' => 'AQ', 'alpha3' => 'ATA', 'numeric' => '010', 'tld' => '.aq', 'ioc' => '' ],
		[ 'name' => 'Antigua und Barbuda', 'alpha2' => 'AG', 'alpha3' => 'ATG', 'numeric' => '028', 'tld' => '.ag', 'ioc' => 'ANT' ],
		[ 'name' => 'Äquatorialguinea', 'alpha2' => 'GQ', 'alpha3' => 'GNQ', 'numeric' => '226', 'tld' => '.gq', 'ioc' => 'GEQ' ],
		[ 'name' => 'Argentinien', 'alpha2' => 'AR', 'alpha3' => 'ARG', 'numeric' => '032', 'tld' => '.ar', 'ioc' => 'ARG' ],
		[ 'name' => 'Armenien', 'alpha2' => 'AM', 'alpha3' => 'ARM', 'numeric' => '051', 'tld' => '.am', 'ioc' => 'ARM' ],
		[ 'name' => 'Aruba', 'alpha2' => 'AW', 'alpha3' => 'ABW', 'numeric' => '533', 'tld' => '.aw', 'ioc' => 'ARU' ],
		[ 'name' => 'Ascension', 'alpha2' => 'AC', 'alpha3' => 'ASC', 'numeric' => '', 'tld' => '.ac', 'ioc' => '' ],
		[ 'name' => 'Aserbaidschan', 'alpha2' => 'AZ', 'alpha3' => 'AZE', 'numeric' => '031', 'tld' => '.az', 'ioc' => 'AZE' ],
		[ 'name' => 'Äthiopien', 'alpha2' => 'ET', 'alpha3' => 'ETH', 'numeric' => '231', 'tld' => '.et', 'ioc' => 'ETH' ],
		[ 'name' => 'Australien', 'alpha2' => 'AU', 'alpha3' => 'AUS', 'numeric' => '036', 'tld' => '.au', 'ioc' => 'AUS' ],
		[ 'name' => 'Bahamas', 'alpha2' => 'BS', 'alpha3' => 'BHS', 'numeric' => '044', 'tld' => '.bs', 'ioc' => 'BAH' ],
		[ 'name' => 'Bahrain', 'alpha2' => 'BH', 'alpha3' => 'BHR', 'numeric' => '048', 'tld' => '.bh', 'ioc' => 'BRN' ],
		[ 'name' => 'Bangladesch', 'alpha2' => 'BD', 'alpha3' => 'BGD', 'numeric' => '050', 'tld' => '.bd', 'ioc' => 'BAN' ],
		[ 'name' => 'Barbados', 'alpha2' => 'BB', 'alpha3' => 'BRB', 'numeric' => '052', 'tld' => '.bb', 'ioc' => 'BAR' ],
		[ 'name' => 'Weißrussland', 'alpha2' => 'BY', 'alpha3' => 'BLR', 'numeric' => '112', 'tld' => '.by', 'ioc' => 'BLR' ],
		[ 'name' => 'Belgien', 'alpha2' => 'BE', 'alpha3' => 'BEL', 'numeric' => '056', 'tld' => '.be', 'ioc' => 'BEL' ],
		[ 'name' => 'Belize', 'alpha2' => 'BZ', 'alpha3' => 'BLZ', 'numeric' => '084', 'tld' => '.bz', 'ioc' => 'BIZ' ],
		[ 'name' => 'Benin', 'alpha2' => 'BJ', 'alpha3' => 'BEN', 'numeric' => '204', 'tld' => '.bj', 'ioc' => 'BEN' ],
		[ 'name' => 'Bermuda', 'alpha2' => 'BM', 'alpha3' => 'BMU', 'numeric' => '060', 'tld' => '.bm', 'ioc' => 'BER' ],
		[ 'name' => 'Bhutan', 'alpha2' => 'BT', 'alpha3' => 'BTN', 'numeric' => '064', 'tld' => '.bt', 'ioc' => 'BHU' ],
		[ 'name' => 'Bolivien', 'alpha2' => 'BO', 'alpha3' => 'BOL', 'numeric' => '068', 'tld' => '.bo', 'ioc' => 'BOL' ],
		[ 'name' => 'Bonaire, Sint Eustatius und Saba', 'alpha2' => 'BQ', 'alpha3' => 'BES', 'numeric' => '535', 'tld' => '', 'ioc' => '' ],
		[ 'name' => 'Bosnien und Herzegowina', 'alpha2' => 'BA', 'alpha3' => 'BIH', 'numeric' => '070', 'tld' => '.ba', 'ioc' => 'BIH' ],
		[ 'name' => 'Botswana', 'alpha2' => 'BW', 'alpha3' => 'BWA', 'numeric' => '072', 'tld' => '.bw', 'ioc' => 'BOT' ],
		[ 'name' => 'Bouvetinsel', 'alpha2' => 'BV', 'alpha3' => 'BVT', 'numeric' => '074', 'tld' => '.bv', 'ioc' => '' ],
		[ 'name' => 'Brasilien', 'alpha2' => 'BR', 'alpha3' => 'BRA', 'numeric' => '076', 'tld' => '.br', 'ioc' => 'BRA' ],
		[ 'name' => 'Britische Jungferninseln', 'alpha2' => 'VG', 'alpha3' => 'VGB', 'numeric' => '092', 'tld' => '.vg', 'ioc' => 'IVB' ],
		[ 'name' => 'Britisches Territorium im Indischen Ozean', 'alpha2' => 'IO', 'alpha3' => 'IOT', 'numeric' => '086', 'tld' => '.io', 'ioc' => '' ],
		[ 'name' => 'Brunei Darussalam', 'alpha2' => 'BN', 'alpha3' => 'BRN', 'numeric' => '096', 'tld' => '.bn', 'ioc' => 'BRU' ],
		[ 'name' => 'Bulgarien', 'alpha2' => 'BG', 'alpha3' => 'BGR', 'numeric' => '100', 'tld' => '.bg', 'ioc' => 'BUL' ],
		[ 'name' => 'Burkina Faso', 'alpha2' => 'BF', 'alpha3' => 'BFA', 'numeric' => '854', 'tld' => '.bf', 'ioc' => 'BUR' ],
		[ 'name' => 'Burma', 'alpha2' => 'BU', 'alpha3' => 'BUR', 'numeric' => '104', 'tld' => '.mm', 'ioc' => '' ],
		[ 'name' => 'Burundi', 'alpha2' => 'BI', 'alpha3' => 'BDI', 'numeric' => '108', 'tld' => '.bi', 'ioc' => 'BDI' ],
		[ 'name' => 'Ceuta, Melilla', 'alpha2' => 'EA', 'alpha3' => '', 'numeric' => '', 'tld' => '', 'ioc' => '' ],
		[ 'name' => 'Chile', 'alpha2' => 'CL', 'alpha3' => 'CHL', 'numeric' => '152', 'tld' => '.cl', 'ioc' => 'CHI' ],
		[ 'name' => 'China', 'alpha2' => 'CN', 'alpha3' => 'CHN', 'numeric' => '156', 'tld' => '.cn', 'ioc' => 'CHN' ],
		[ 'name' => 'Clipperton', 'alpha2' => 'CP', 'alpha3' => 'CPT', 'numeric' => '', 'tld' => '', 'ioc' => '' ],
		[ 'name' => 'Cookinseln', 'alpha2' => 'CK', 'alpha3' => 'COK', 'numeric' => '184', 'tld' => '.ck', 'ioc' => 'COK' ],
		[ 'name' => 'Costa Rica', 'alpha2' => 'CR', 'alpha3' => 'CRI', 'numeric' => '188', 'tld' => '.cr', 'ioc' => 'CRC' ],
		[ 'name' => 'Elfenbeinküste', 'alpha2' => 'CI', 'alpha3' => 'CIV', 'numeric' => '384', 'tld' => '.ci', 'ioc' => 'CIV' ],
		[ 'name' => 'Curaçao', 'alpha2' => 'CW', 'alpha3' => 'CUW', 'numeric' => '531', 'tld' => '.cw', 'ioc' => '' ],
		[ 'name' => 'Dänemark', 'alpha2' => 'DK', 'alpha3' => 'DNK', 'numeric' => '208', 'tld' => '.dk', 'ioc' => 'DEN' ],
		[ 'name' => 'DDR', 'alpha2' => 'DD', 'alpha3' => '', 'numeric' => '', 'tld' => '.dd', 'ioc' => 'GDR' ],
		[ 'name' => 'BRD', 'alpha2' => 'DE', 'alpha3' => 'DEU', 'numeric' => '276', 'tld' => '.de', 'ioc' => 'FRG' ],
		[ 'name' => 'Deutschland', 'alpha2' => 'DE', 'alpha3' => 'DEU', 'numeric' => '276', 'tld' => '.de', 'ioc' => 'GER' ],
		[ 'name' => 'Diego Garcia', 'alpha2' => 'DG', 'alpha3' => 'DGA', 'numeric' => '', 'tld' => '', 'ioc' => '' ],
		[ 'name' => 'Dominica', 'alpha2' => 'DM', 'alpha3' => 'DMA', 'numeric' => '212', 'tld' => '.dm', 'ioc' => 'DMA' ],
		[ 'name' => 'Dominikanische Republik', 'alpha2' => 'DO', 'alpha3' => 'DOM', 'numeric' => '214', 'tld' => '.do', 'ioc' => 'DOM' ],
		[ 'name' => 'Dschibuti', 'alpha2' => 'DJ', 'alpha3' => 'DJI', 'numeric' => '262', 'tld' => '.dj', 'ioc' => 'DJI' ],
		[ 'name' => 'Ekuador', 'alpha2' => 'EC', 'alpha3' => 'ECU', 'numeric' => '218', 'tld' => '.ec', 'ioc' => 'ECU' ],
		[ 'name' => 'El Salvador', 'alpha2' => 'SV', 'alpha3' => 'SLV', 'numeric' => '222', 'tld' => '.sv', 'ioc' => 'ESA' ],
		[ 'name' => 'Eritrea', 'alpha2' => 'ER', 'alpha3' => 'ERI', 'numeric' => '232', 'tld' => '.er', 'ioc' => 'ERI' ],
		[ 'name' => 'Estland', 'alpha2' => 'EE', 'alpha3' => 'EST', 'numeric' => '233', 'tld' => '.ee', 'ioc' => 'EST' ],
		[ 'name' => 'Falklandinseln', 'alpha2' => 'FK', 'alpha3' => 'FLK', 'numeric' => '238', 'tld' => '.fk', 'ioc' => '' ],
		[ 'name' => 'Färöer', 'alpha2' => 'FO', 'alpha3' => 'FRO', 'numeric' => '234', 'tld' => '.fo', 'ioc' => 'FRO' ],
		[ 'name' => 'Fidschi', 'alpha2' => 'FJ', 'alpha3' => 'FJI', 'numeric' => '242', 'tld' => '.fj', 'ioc' => 'FIJ' ],
		[ 'name' => 'Finnland', 'alpha2' => 'FI', 'alpha3' => 'FIN', 'numeric' => '246', 'tld' => '.fi', 'ioc' => 'FIN' ],
		[ 'name' => 'Frankreich', 'alpha2' => 'FR', 'alpha3' => 'FRA', 'numeric' => '250', 'tld' => '.fr', 'ioc' => 'FRA' ],
		[ 'name' => 'Französisch-Guayana', 'alpha2' => 'GF', 'alpha3' => 'GUF', 'numeric' => '254', 'tld' => '.gf', 'ioc' => '' ],
		[ 'name' => 'Französisch-Polynesien', 'alpha2' => 'PF', 'alpha3' => 'PYF', 'numeric' => '258', 'tld' => '.pf', 'ioc' => '' ],
		[ 'name' => 'Französische Süd- und Antarktisgebiete', 'alpha2' => 'TF', 'alpha3' => 'ATF', 'numeric' => '260', 'tld' => '.tf', 'ioc' => '' ],
		[ 'name' => 'Gabun', 'alpha2' => 'GA', 'alpha3' => 'GAB', 'numeric' => '266', 'tld' => '.ga', 'ioc' => 'GAB' ],
		[ 'name' => 'Gambia', 'alpha2' => 'GM', 'alpha3' => 'GMB', 'numeric' => '270', 'tld' => '.gm', 'ioc' => 'GAM' ],
		[ 'name' => 'Georgien', 'alpha2' => 'GE', 'alpha3' => 'GEO', 'numeric' => '268', 'tld' => '.ge', 'ioc' => 'GEO' ],
		[ 'name' => 'Ghana', 'alpha2' => 'GH', 'alpha3' => 'GHA', 'numeric' => '288', 'tld' => '.gh', 'ioc' => 'GHA' ],
		[ 'name' => 'Gibraltar', 'alpha2' => 'GI', 'alpha3' => 'GIB', 'numeric' => '292', 'tld' => '.gi', 'ioc' => '' ],
		[ 'name' => 'Grenada', 'alpha2' => 'GD', 'alpha3' => 'GRD', 'numeric' => '308', 'tld' => '.gd', 'ioc' => 'GRN' ],
		[ 'name' => 'Griechenland', 'alpha2' => 'GR', 'alpha3' => 'GRC', 'numeric' => '300', 'tld' => '.gr', 'ioc' => 'GRE' ],
		[ 'name' => 'Grönland', 'alpha2' => 'GL', 'alpha3' => 'GRL', 'numeric' => '304', 'tld' => '.gl', 'ioc' => '' ],
		[ 'name' => 'Guadeloupe', 'alpha2' => 'GP', 'alpha3' => 'GLP', 'numeric' => '312', 'tld' => '.gp', 'ioc' => '' ],
		[ 'name' => 'Guam', 'alpha2' => 'GU', 'alpha3' => 'GUM', 'numeric' => '316', 'tld' => '.gu', 'ioc' => 'GUM' ],
		[ 'name' => 'Guatemala', 'alpha2' => 'GT', 'alpha3' => 'GTM', 'numeric' => '320', 'tld' => '.gt', 'ioc' => 'GUA' ],
		[ 'name' => 'Guernsey', 'alpha2' => 'GG', 'alpha3' => 'GGY', 'numeric' => '831', 'tld' => '.gg', 'ioc' => '' ],
		[ 'name' => 'Guinea', 'alpha2' => 'GN', 'alpha3' => 'GIN', 'numeric' => '324', 'tld' => '.gn', 'ioc' => 'GUI' ],
		[ 'name' => 'Guinea-Bissau', 'alpha2' => 'GW', 'alpha3' => 'GNB', 'numeric' => '624', 'tld' => '.gw', 'ioc' => 'GBS' ],
		[ 'name' => 'Guyana', 'alpha2' => 'GY', 'alpha3' => 'GUY', 'numeric' => '328', 'tld' => '.gy', 'ioc' => 'GUY' ],
		[ 'name' => 'Haiti', 'alpha2' => 'HT', 'alpha3' => 'HTI', 'numeric' => '332', 'tld' => '.ht', 'ioc' => 'HAI' ],
		[ 'name' => 'Heard und McDonaldinseln', 'alpha2' => 'HM', 'alpha3' => 'HMD', 'numeric' => '334', 'tld' => '.hm', 'ioc' => '' ],
		[ 'name' => 'Honduras', 'alpha2' => 'HN', 'alpha3' => 'HND', 'numeric' => '340', 'tld' => '.hn', 'ioc' => 'HON' ],
		[ 'name' => 'Hongkong', 'alpha2' => 'HK', 'alpha3' => 'HKG', 'numeric' => '344', 'tld' => '.hk', 'ioc' => 'HKG' ],
		[ 'name' => 'Indien', 'alpha2' => 'IN', 'alpha3' => 'IND', 'numeric' => '356', 'tld' => '.in', 'ioc' => 'IND' ],
		[ 'name' => 'Indonesien', 'alpha2' => 'ID', 'alpha3' => 'IDN', 'numeric' => '360', 'tld' => '.id', 'ioc' => 'INA' ],
		[ 'name' => 'Insel Man', 'alpha2' => 'IM', 'alpha3' => 'IMN', 'numeric' => '833', 'tld' => '.im', 'ioc' => '' ],
		[ 'name' => 'Irak', 'alpha2' => 'IQ', 'alpha3' => 'IRQ', 'numeric' => '368', 'tld' => '.iq', 'ioc' => 'IRQ' ],
		[ 'name' => 'Iran', 'alpha2' => 'IR', 'alpha3' => 'IRN', 'numeric' => '364', 'tld' => '.ir', 'ioc' => 'IRI' ],
		[ 'name' => 'Irland', 'alpha2' => 'IE', 'alpha3' => 'IRL', 'numeric' => '372', 'tld' => '.ie', 'ioc' => 'IRL' ],
		[ 'name' => 'Island', 'alpha2' => 'IS', 'alpha3' => 'ISL', 'numeric' => '352', 'tld' => '.is', 'ioc' => 'ISL' ],
		[ 'name' => 'Israel', 'alpha2' => 'IL', 'alpha3' => 'ISR', 'numeric' => '376', 'tld' => '.il', 'ioc' => 'ISR' ],
		[ 'name' => 'Italien', 'alpha2' => 'IT', 'alpha3' => 'ITA', 'numeric' => '380', 'tld' => '.it', 'ioc' => 'ITA' ],
		[ 'name' => 'Jamaika', 'alpha2' => 'JM', 'alpha3' => 'JAM', 'numeric' => '388', 'tld' => '.jm', 'ioc' => 'JAM' ],
		[ 'name' => 'Japan', 'alpha2' => 'JP', 'alpha3' => 'JPN', 'numeric' => '392', 'tld' => '.jp', 'ioc' => 'JPN' ],
		[ 'name' => 'Jemen', 'alpha2' => 'YE', 'alpha3' => 'YEM', 'numeric' => '887', 'tld' => '.ye', 'ioc' => 'YEM' ],
		[ 'name' => 'Jersey', 'alpha2' => 'JE', 'alpha3' => 'JEY', 'numeric' => '832', 'tld' => '.je', 'ioc' => '' ],
		[ 'name' => 'Jordanien', 'alpha2' => 'JO', 'alpha3' => 'JOR', 'numeric' => '400', 'tld' => '.jo', 'ioc' => 'JOR' ],
		[ 'name' => 'Jugoslawien', 'alpha2' => 'YU', 'alpha3' => 'YUG', 'numeric' => '891', 'tld' => '.yu', 'ioc' => 'YUG' ],
		[ 'name' => 'Kaimaninseln', 'alpha2' => 'KY', 'alpha3' => 'CYM', 'numeric' => '136', 'tld' => '.ky', 'ioc' => 'CAY' ],
		[ 'name' => 'Kambodscha', 'alpha2' => 'KH', 'alpha3' => 'KHM', 'numeric' => '116', 'tld' => '.kh', 'ioc' => 'CAM' ],
		[ 'name' => 'Kamerun', 'alpha2' => 'CM', 'alpha3' => 'CMR', 'numeric' => '120', 'tld' => '.cm', 'ioc' => 'CMR' ],
		[ 'name' => 'Kanada', 'alpha2' => 'CA', 'alpha3' => 'CAN', 'numeric' => '124', 'tld' => '.ca', 'ioc' => 'CAN' ],
		[ 'name' => 'Kanarische Inseln', 'alpha2' => 'IC', 'alpha3' => '', 'numeric' => '', 'tld' => '', 'ioc' => '' ],
		[ 'name' => 'Kap Verde', 'alpha2' => 'CV', 'alpha3' => 'CPV', 'numeric' => '132', 'tld' => '.cv', 'ioc' => 'CPV' ],
		[ 'name' => 'Kasachstan', 'alpha2' => 'KZ', 'alpha3' => 'KAZ', 'numeric' => '398', 'tld' => '.kz', 'ioc' => 'KAZ' ],
		[ 'name' => 'Katar', 'alpha2' => 'QA', 'alpha3' => 'QAT', 'numeric' => '634', 'tld' => '.qa', 'ioc' => 'QAT' ],
		[ 'name' => 'Kenia', 'alpha2' => 'KE', 'alpha3' => 'KEN', 'numeric' => '404', 'tld' => '.ke', 'ioc' => 'KEN' ],
		[ 'name' => 'Kirgisistan', 'alpha2' => 'KG', 'alpha3' => 'KGZ', 'numeric' => '417', 'tld' => '.kg', 'ioc' => 'KGZ' ],
		[ 'name' => 'Kiribati', 'alpha2' => 'KI', 'alpha3' => 'KIR', 'numeric' => '296', 'tld' => '.ki', 'ioc' => 'KIR' ],
		[ 'name' => 'Kokosinseln', 'alpha2' => 'CC', 'alpha3' => 'CCK', 'numeric' => '166', 'tld' => '.cc', 'ioc' => '' ],
		[ 'name' => 'Kolumbien', 'alpha2' => 'CO', 'alpha3' => 'COL', 'numeric' => '170', 'tld' => '.co', 'ioc' => 'COL' ],
		[ 'name' => 'Komoren', 'alpha2' => 'KM', 'alpha3' => 'COM', 'numeric' => '174', 'tld' => '.km', 'ioc' => 'COM' ],
		[ 'name' => 'Kongo, Demokratische Republik', 'alpha2' => 'CD', 'alpha3' => 'COD', 'numeric' => '180', 'tld' => '.cd', 'ioc' => 'COD' ],
		[ 'name' => 'Kongo, Republik', 'alpha2' => 'CG', 'alpha3' => 'COG', 'numeric' => '178', 'tld' => '.cg', 'ioc' => 'CGO' ],
		[ 'name' => 'Nordkorea', 'alpha2' => 'KP', 'alpha3' => 'PRK', 'numeric' => '408', 'tld' => '.kp', 'ioc' => 'PRK' ],
		[ 'name' => 'Südkorea', 'alpha2' => 'KR', 'alpha3' => 'KOR', 'numeric' => '410', 'tld' => '.kr', 'ioc' => 'KOR' ],
		[ 'name' => 'Kosovo', 'alpha2' => 'XK', 'alpha3' => 'XKX', 'numeric' => '', 'tld' => '', 'ioc' => 'KOS' ],
		[ 'name' => 'Kroatien', 'alpha2' => 'HR', 'alpha3' => 'HRV', 'numeric' => '191', 'tld' => '.hr', 'ioc' => 'CRO' ],
		[ 'name' => 'Kuba', 'alpha2' => 'CU', 'alpha3' => 'CUB', 'numeric' => '192', 'tld' => '.cu', 'ioc' => 'CUB' ],
		[ 'name' => 'Kuwait', 'alpha2' => 'KW', 'alpha3' => 'KWT', 'numeric' => '414', 'tld' => '.kw', 'ioc' => 'KUW' ],
		[ 'name' => 'Laos', 'alpha2' => 'LA', 'alpha3' => 'LAO', 'numeric' => '418', 'tld' => '.la', 'ioc' => 'LAO' ],
		[ 'name' => 'Lesotho', 'alpha2' => 'LS', 'alpha3' => 'LSO', 'numeric' => '426', 'tld' => '.ls', 'ioc' => 'LES' ],
		[ 'name' => 'Lettland', 'alpha2' => 'LV', 'alpha3' => 'LVA', 'numeric' => '428', 'tld' => '.lv', 'ioc' => 'LAT' ],
		[ 'name' => 'Libanon', 'alpha2' => 'LB', 'alpha3' => 'LBN', 'numeric' => '422', 'tld' => '.lb', 'ioc' => 'LIB' ],
		[ 'name' => 'Liberia', 'alpha2' => 'LR', 'alpha3' => 'LBR', 'numeric' => '430', 'tld' => '.lr', 'ioc' => 'LBR' ],
		[ 'name' => 'Libyen', 'alpha2' => 'LY', 'alpha3' => 'LBY', 'numeric' => '434', 'tld' => '.ly', 'ioc' => 'LBA' ],
		[ 'name' => 'Liechtenstein', 'alpha2' => 'LI', 'alpha3' => 'LIE', 'numeric' => '438', 'tld' => '.li', 'ioc' => 'LIE' ],
		[ 'name' => 'Litauen', 'alpha2' => 'LT', 'alpha3' => 'LTU', 'numeric' => '440', 'tld' => '.lt', 'ioc' => 'LTU' ],
		[ 'name' => 'Luxemburg', 'alpha2' => 'LU', 'alpha3' => 'LUX', 'numeric' => '442', 'tld' => '.lu', 'ioc' => 'LUX' ],
		[ 'name' => 'Macau', 'alpha2' => 'MO', 'alpha3' => 'MAC', 'numeric' => '446', 'tld' => '.mo', 'ioc' => '' ],
		[ 'name' => 'Madagaskar', 'alpha2' => 'MG', 'alpha3' => 'MDG', 'numeric' => '450', 'tld' => '.mg', 'ioc' => 'MAD' ],
		[ 'name' => 'Malawi', 'alpha2' => 'MW', 'alpha3' => 'MWI', 'numeric' => '454', 'tld' => '.mw', 'ioc' => 'MAW' ],
		[ 'name' => 'Malaysia', 'alpha2' => 'MY', 'alpha3' => 'MYS', 'numeric' => '458', 'tld' => '.my', 'ioc' => 'MAS' ],
		[ 'name' => 'Malediven', 'alpha2' => 'MV', 'alpha3' => 'MDV', 'numeric' => '462', 'tld' => '.mv', 'ioc' => 'MDV' ],
		[ 'name' => 'Mali', 'alpha2' => 'ML', 'alpha3' => 'MLI', 'numeric' => '466', 'tld' => '.ml', 'ioc' => 'MLI' ],
		[ 'name' => 'Malta', 'alpha2' => 'MT', 'alpha3' => 'MLT', 'numeric' => '470', 'tld' => '.mt', 'ioc' => 'MLT' ],
		[ 'name' => 'Marokko', 'alpha2' => 'MA', 'alpha3' => 'MAR', 'numeric' => '504', 'tld' => '.ma', 'ioc' => 'MAR' ],
		[ 'name' => 'Marshallinseln', 'alpha2' => 'MH', 'alpha3' => 'MHL', 'numeric' => '584', 'tld' => '.mh', 'ioc' => 'MHL' ],
		[ 'name' => 'Martinique', 'alpha2' => 'MQ', 'alpha3' => 'MTQ', 'numeric' => '474', 'tld' => '.mq', 'ioc' => '' ],
		[ 'name' => 'Mauretanien', 'alpha2' => 'MR', 'alpha3' => 'MRT', 'numeric' => '478', 'tld' => '.mr', 'ioc' => 'MTN' ],
		[ 'name' => 'Mauritius', 'alpha2' => 'MU', 'alpha3' => 'MUS', 'numeric' => '480', 'tld' => '.mu', 'ioc' => 'MRI' ],
		[ 'name' => 'Mayotte', 'alpha2' => 'YT', 'alpha3' => 'MYT', 'numeric' => '175', 'tld' => '.yt', 'ioc' => '' ],
		[ 'name' => 'Mexiko', 'alpha2' => 'MX', 'alpha3' => 'MEX', 'numeric' => '484', 'tld' => '.mx', 'ioc' => 'MEX' ],
		[ 'name' => 'Mikronesien', 'alpha2' => 'FM', 'alpha3' => 'FSM', 'numeric' => '583', 'tld' => '.fm', 'ioc' => 'FSM' ],
		[ 'name' => 'Moldawien', 'alpha2' => 'MD', 'alpha3' => 'MDA', 'numeric' => '498', 'tld' => '.md', 'ioc' => 'MDA' ],
		[ 'name' => 'Monaco', 'alpha2' => 'MC', 'alpha3' => 'MCO', 'numeric' => '492', 'tld' => '.mc', 'ioc' => 'MON' ],
		[ 'name' => 'Mongolei', 'alpha2' => 'MN', 'alpha3' => 'MNG', 'numeric' => '496', 'tld' => '.mn', 'ioc' => 'MGL' ],
		[ 'name' => 'Montenegro', 'alpha2' => 'ME', 'alpha3' => 'MNE', 'numeric' => '499', 'tld' => '.me', 'ioc' => 'MNE' ],
		[ 'name' => 'Montserrat', 'alpha2' => 'MS', 'alpha3' => 'MSR', 'numeric' => '500', 'tld' => '.ms', 'ioc' => '' ],
		[ 'name' => 'Mosambik', 'alpha2' => 'MZ', 'alpha3' => 'MOZ', 'numeric' => '508', 'tld' => '.mz', 'ioc' => 'MOZ' ],
		[ 'name' => 'Myanmar', 'alpha2' => 'MM', 'alpha3' => 'MMR', 'numeric' => '104', 'tld' => '.mm', 'ioc' => 'MYA' ],
		[ 'name' => 'Namibia', 'alpha2' => 'NA', 'alpha3' => 'NAM', 'numeric' => '516', 'tld' => '.na', 'ioc' => 'NAM' ],
		[ 'name' => 'Nauru', 'alpha2' => 'NR', 'alpha3' => 'NRU', 'numeric' => '520', 'tld' => '.nr', 'ioc' => 'NRU' ],
		[ 'name' => 'Nepal', 'alpha2' => 'NP', 'alpha3' => 'NPL', 'numeric' => '524', 'tld' => '.np', 'ioc' => 'NEP' ],
		[ 'name' => 'Neukaledonien', 'alpha2' => 'NC', 'alpha3' => 'NCL', 'numeric' => '540', 'tld' => '.nc', 'ioc' => '' ],
		[ 'name' => 'Neuseeland', 'alpha2' => 'NZ', 'alpha3' => 'NZL', 'numeric' => '554', 'tld' => '.nz', 'ioc' => 'NZL' ],
		[ 'name' => 'Neutrale Zone', 'alpha2' => 'NT', 'alpha3' => 'NTZ', 'numeric' => '536', 'tld' => '', 'ioc' => '' ],
		[ 'name' => 'Nicaragua', 'alpha2' => 'NI', 'alpha3' => 'NIC', 'numeric' => '558', 'tld' => '.ni', 'ioc' => 'NCA' ],
		[ 'name' => 'Niederlande', 'alpha2' => 'NL', 'alpha3' => 'NLD', 'numeric' => '528', 'tld' => '.nl', 'ioc' => 'NED' ],
		[ 'name' => 'Niederländische Antillen', 'alpha2' => 'AN', 'alpha3' => 'ANT', 'numeric' => '530', 'tld' => '.an', 'ioc' => 'AHO' ],
		[ 'name' => 'Niger', 'alpha2' => 'NE', 'alpha3' => 'NER', 'numeric' => '562', 'tld' => '.ne', 'ioc' => 'NIG' ],
		[ 'name' => 'Nigeria', 'alpha2' => 'NG', 'alpha3' => 'NGA', 'numeric' => '566', 'tld' => '.ng', 'ioc' => 'NGR' ],
		[ 'name' => 'Niue', 'alpha2' => 'NU', 'alpha3' => 'NIU', 'numeric' => '570', 'tld' => '.nu', 'ioc' => '' ],
		[ 'name' => 'Nördliche Marianen', 'alpha2' => 'MP', 'alpha3' => 'MNP', 'numeric' => '580', 'tld' => '.mp', 'ioc' => '' ],
		[ 'name' => 'Nordmazedonien', 'alpha2' => 'MK', 'alpha3' => 'MKD', 'numeric' => '807', 'tld' => '.mk', 'ioc' => 'MKD' ],
		[ 'name' => 'Norfolkinsel', 'alpha2' => 'NF', 'alpha3' => 'NFK', 'numeric' => '574', 'tld' => '.nf', 'ioc' => '' ],
		[ 'name' => 'Norwegen', 'alpha2' => 'NO', 'alpha3' => 'NOR', 'numeric' => '578', 'tld' => '.no', 'ioc' => 'NOR' ],
		[ 'name' => 'Oman', 'alpha2' => 'OM', 'alpha3' => 'OMN', 'numeric' => '512', 'tld' => '.om', 'ioc' => 'OMA' ],
		[ 'name' => 'Österreich', 'alpha2' => 'AT', 'alpha3' => 'AUT', 'numeric' => '040', 'tld' => '.at', 'ioc' => 'AUT' ],
		[ 'name' => 'Osttimor', 'alpha2' => 'TL    )', 'alpha3' => 'TLS', 'numeric' => '626', 'tld' => '.tl', 'ioc' => 'TLS' ],
		[ 'name' => 'Pakistan', 'alpha2' => 'PK', 'alpha3' => 'PAK', 'numeric' => '586', 'tld' => '.pk', 'ioc' => 'PAK' ],
		[ 'name' => 'Palästina', 'alpha2' => 'PS', 'alpha3' => 'PSE', 'numeric' => '275', 'tld' => '.ps', 'ioc' => 'PLE' ],
		[ 'name' => 'Palau', 'alpha2' => 'PW', 'alpha3' => 'PLW', 'numeric' => '585', 'tld' => '.pw', 'ioc' => 'PLW' ],
		[ 'name' => 'Panama', 'alpha2' => 'PA', 'alpha3' => 'PAN', 'numeric' => '591', 'tld' => '.pa', 'ioc' => 'PAN' ],
		[ 'name' => 'Papua-Neuguinea', 'alpha2' => 'PG', 'alpha3' => 'PNG', 'numeric' => '598', 'tld' => '.pg', 'ioc' => 'PNG' ],
		[ 'name' => 'Paraguay', 'alpha2' => 'PY', 'alpha3' => 'PRY', 'numeric' => '600', 'tld' => '.py', 'ioc' => 'PAR' ],
		[ 'name' => 'Peru', 'alpha2' => 'PE', 'alpha3' => 'PER', 'numeric' => '604', 'tld' => '.pe', 'ioc' => 'PER' ],
		[ 'name' => 'Philippinen', 'alpha2' => 'PH', 'alpha3' => 'PHL', 'numeric' => '608', 'tld' => '.ph', 'ioc' => 'PHI' ],
		[ 'name' => 'Pitcairninseln', 'alpha2' => 'PN', 'alpha3' => 'PCN', 'numeric' => '612', 'tld' => '.pn', 'ioc' => '' ],
		[ 'name' => 'Polen', 'alpha2' => 'PL', 'alpha3' => 'POL', 'numeric' => '616', 'tld' => '.pl', 'ioc' => 'POL' ],
		[ 'name' => 'Portugal', 'alpha2' => 'PT', 'alpha3' => 'PRT', 'numeric' => '620', 'tld' => '.pt', 'ioc' => 'POR' ],
		[ 'name' => 'Puerto Rico', 'alpha2' => 'PR', 'alpha3' => 'PRI', 'numeric' => '630', 'tld' => '.pr', 'ioc' => 'PUR' ],
		[ 'name' => 'Réunion', 'alpha2' => 'RE', 'alpha3' => 'REU', 'numeric' => '638', 'tld' => '.re', 'ioc' => '' ],
		[ 'name' => 'Ruanda', 'alpha2' => 'RW', 'alpha3' => 'RWA', 'numeric' => '646', 'tld' => '.rw', 'ioc' => 'RWA' ],
		[ 'name' => 'Rumänien', 'alpha2' => 'RO', 'alpha3' => 'ROU', 'numeric' => '642', 'tld' => '.ro', 'ioc' => 'ROU' ],
		[ 'name' => 'Russland', 'alpha2' => 'RU', 'alpha3' => 'RUS', 'numeric' => '643', 'tld' => '.ru', 'ioc' => 'RUS' ],
		[ 'name' => 'Salomonen', 'alpha2' => 'SB', 'alpha3' => 'SLB', 'numeric' => '090', 'tld' => '.sb', 'ioc' => 'SOL' ],
		[ 'name' => 'Saint-Barthélemy', 'alpha2' => 'BL', 'alpha3' => 'BLM', 'numeric' => '652', 'tld' => '.bl', 'ioc' => '' ],
		[ 'name' => 'Saint-Martin', 'alpha2' => 'MF', 'alpha3' => 'MAF', 'numeric' => '663', 'tld' => '.mf', 'ioc' => '' ],
		[ 'name' => 'Sambia', 'alpha2' => 'ZM', 'alpha3' => 'ZMB', 'numeric' => '894', 'tld' => '.zm', 'ioc' => 'ZAM' ],
		[ 'name' => 'Samoa', 'alpha2' => 'WS', 'alpha3' => 'WSM', 'numeric' => '882', 'tld' => '.ws', 'ioc' => 'SAM' ],
		[ 'name' => 'San Marino', 'alpha2' => 'SM', 'alpha3' => 'SMR', 'numeric' => '674', 'tld' => '.sm', 'ioc' => 'SMR' ],
		[ 'name' => 'São Tomé und Príncipe', 'alpha2' => 'ST', 'alpha3' => 'STP', 'numeric' => '678', 'tld' => '.st', 'ioc' => 'STP' ],
		[ 'name' => 'Saudi-Arabien', 'alpha2' => 'SA', 'alpha3' => 'SAU', 'numeric' => '682', 'tld' => '.sa', 'ioc' => 'KSA' ],
		[ 'name' => 'Schweden', 'alpha2' => 'SE', 'alpha3' => 'SWE', 'numeric' => '752', 'tld' => '.se', 'ioc' => 'SWE' ],
		[ 'name' => 'Schweiz', 'alpha2' => 'CH', 'alpha3' => 'CHE', 'numeric' => '756', 'tld' => '.ch', 'ioc' => 'SUI' ],
		[ 'name' => 'Senegal', 'alpha2' => 'SN', 'alpha3' => 'SEN', 'numeric' => '686', 'tld' => '.sn', 'ioc' => 'SEN' ],
		[ 'name' => 'Serbien', 'alpha2' => 'RS', 'alpha3' => 'SRB', 'numeric' => '688', 'tld' => '.rs', 'ioc' => 'SRB' ],
		[ 'name' => 'Serbien und Montenegro', 'alpha2' => 'CS', 'alpha3' => 'SCG', 'numeric' => '891', 'tld' => '.yu', 'ioc' => 'SCG' ],
		[ 'name' => 'Seychellen', 'alpha2' => 'SC', 'alpha3' => 'SYC', 'numeric' => '690', 'tld' => '.sc', 'ioc' => 'SEY' ],
		[ 'name' => 'Sierra Leone', 'alpha2' => 'SL', 'alpha3' => 'SLE', 'numeric' => '694', 'tld' => '.sl', 'ioc' => 'SLE' ],
		[ 'name' => 'Simbabwe', 'alpha2' => 'ZW', 'alpha3' => 'ZWE', 'numeric' => '716', 'tld' => '.zw', 'ioc' => 'ZIM' ],
		[ 'name' => 'Singapur', 'alpha2' => 'SG', 'alpha3' => 'SGP', 'numeric' => '702', 'tld' => '.sg', 'ioc' => 'SGP' ],
		[ 'name' => 'Sint Maarten', 'alpha2' => 'SX', 'alpha3' => 'SXM', 'numeric' => '534', 'tld' => '', 'ioc' => '' ],
		[ 'name' => 'Slowakei', 'alpha2' => 'SK', 'alpha3' => 'SVK', 'numeric' => '703', 'tld' => '.sk', 'ioc' => 'SVK' ],
		[ 'name' => 'Slowenien', 'alpha2' => 'SI', 'alpha3' => 'SVN', 'numeric' => '705', 'tld' => '.si', 'ioc' => 'SLO' ],
		[ 'name' => 'Somalia', 'alpha2' => 'SO', 'alpha3' => 'SOM', 'numeric' => '706', 'tld' => '.so', 'ioc' => 'SOM' ],
		[ 'name' => 'Spanien', 'alpha2' => 'ES', 'alpha3' => 'ESP', 'numeric' => '724', 'tld' => '.es', 'ioc' => 'ESP' ],
		[ 'name' => 'Sri Lanka', 'alpha2' => 'LK', 'alpha3' => 'LKA', 'numeric' => '144', 'tld' => '.lk', 'ioc' => 'SRI' ],
		[ 'name' => 'St. Helena', 'alpha2' => 'SH', 'alpha3' => 'SHN', 'numeric' => '654', 'tld' => '.sh', 'ioc' => '' ],
		[ 'name' => 'St. Kitts und Nevis', 'alpha2' => 'KN', 'alpha3' => 'KNA', 'numeric' => '659', 'tld' => '.kn', 'ioc' => 'SKN' ],
		[ 'name' => 'St. Lucia', 'alpha2' => 'LC', 'alpha3' => 'LCA', 'numeric' => '662', 'tld' => '.lc', 'ioc' => 'LCA' ],
		[ 'name' => 'Saint-Pierre und Miquelon', 'alpha2' => 'PM', 'alpha3' => 'SPM', 'numeric' => '666', 'tld' => '.pm', 'ioc' => '' ],
		[ 'name' => 'St. Vincent und die Grenadinen', 'alpha2' => 'VC', 'alpha3' => 'VCT', 'numeric' => '670', 'tld' => '.vc', 'ioc' => 'VIN' ],
		[ 'name' => 'Südafrika', 'alpha2' => 'ZA', 'alpha3' => 'ZAF', 'numeric' => '710', 'tld' => '.za', 'ioc' => 'RSA' ],
		[ 'name' => 'Sudan', 'alpha2' => 'SD', 'alpha3' => 'SDN', 'numeric' => '729', 'tld' => '.sd', 'ioc' => 'SUD' ],
		[ 'name' => 'Südgeorgien und die Südlichen Sandwichinseln', 'alpha2' => 'GS', 'alpha3' => 'SGS', 'numeric' => '239', 'tld' => '.gs', 'ioc' => '' ],
		[ 'name' => 'Südsudan', 'alpha2' => 'SS', 'alpha3' => 'SSD', 'numeric' => '728', 'tld' => '.ss', 'ioc' => 'SSD' ],
		[ 'name' => 'Suriname', 'alpha2' => 'SR', 'alpha3' => 'SUR', 'numeric' => '740', 'tld' => '.sr', 'ioc' => 'SUR' ],
		[ 'name' => 'Svalbard und Jan Mayen', 'alpha2' => 'SJ', 'alpha3' => 'SJM', 'numeric' => '744', 'tld' => '.sj', 'ioc' => '' ],
		[ 'name' => 'Swasiland', 'alpha2' => 'SZ', 'alpha3' => 'SWZ', 'numeric' => '748', 'tld' => '.sz', 'ioc' => 'SWZ' ],
		[ 'name' => 'Syrien', 'alpha2' => 'SY', 'alpha3' => 'SYR', 'numeric' => '760', 'tld' => '.sy', 'ioc' => 'SYR' ],
		[ 'name' => 'Tadschikistan', 'alpha2' => 'TJ', 'alpha3' => 'TJK', 'numeric' => '762', 'tld' => '.tj', 'ioc' => 'TJK' ],
		[ 'name' => 'Republik China', 'alpha2' => 'TW', 'alpha3' => 'TWN', 'numeric' => '158', 'tld' => '.tw', 'ioc' => 'TPE' ],
		[ 'name' => 'Tansania', 'alpha2' => 'TZ', 'alpha3' => 'TZA', 'numeric' => '834', 'tld' => '.tz', 'ioc' => 'TAN' ],
		[ 'name' => 'Thailand', 'alpha2' => 'TH', 'alpha3' => 'THA', 'numeric' => '764', 'tld' => '.th', 'ioc' => 'THA' ],
		[ 'name' => 'Togo', 'alpha2' => 'TG', 'alpha3' => 'TGO', 'numeric' => '768', 'tld' => '.tg', 'ioc' => 'TOG' ],
		[ 'name' => 'Tokelau', 'alpha2' => 'TK', 'alpha3' => 'TKL', 'numeric' => '772', 'tld' => '.tk', 'ioc' => '' ],
		[ 'name' => 'Tonga', 'alpha2' => 'TO', 'alpha3' => 'TON', 'numeric' => '776', 'tld' => '.to', 'ioc' => 'TGA' ],
		[ 'name' => 'Trinidad und Tobago', 'alpha2' => 'TT', 'alpha3' => 'TTO', 'numeric' => '780', 'tld' => '.tt', 'ioc' => 'TRI' ],
		[ 'name' => 'Tristan da Cunha', 'alpha2' => 'TA', 'alpha3' => 'TAA', 'numeric' => '', 'tld' => '', 'ioc' => '' ],
		[ 'name' => 'Tschad', 'alpha2' => 'TD', 'alpha3' => 'TCD', 'numeric' => '148', 'tld' => '.td', 'ioc' => 'CHA' ],
		[ 'name' => 'Tschechien', 'alpha2' => 'CZ', 'alpha3' => 'CZE', 'numeric' => '203', 'tld' => '.cz', 'ioc' => 'CZE' ],
		[ 'name' => 'Tschechoslowakei', 'alpha2' => 'CS', 'alpha3' => 'CSK', 'numeric' => '200', 'tld' => '.cs', 'ioc' => 'TCH' ],
		[ 'name' => 'Tunesien', 'alpha2' => 'TN', 'alpha3' => 'TUN', 'numeric' => '788', 'tld' => '.tn', 'ioc' => 'TUN' ],
		[ 'name' => 'Türkei', 'alpha2' => 'TR', 'alpha3' => 'TUR', 'numeric' => '792', 'tld' => '.tr', 'ioc' => 'TUR' ],
		[ 'name' => 'Turkmenistan', 'alpha2' => 'TM', 'alpha3' => 'TKM', 'numeric' => '795', 'tld' => '.tm', 'ioc' => 'TKM' ],
		[ 'name' => 'Turks- und Caicosinseln', 'alpha2' => 'TC', 'alpha3' => 'TCA', 'numeric' => '796', 'tld' => '.tc', 'ioc' => '' ],
		[ 'name' => 'Tuvalu', 'alpha2' => 'TV', 'alpha3' => 'TUV', 'numeric' => '798', 'tld' => '.tv', 'ioc' => 'TUV' ],
		[ 'name' => 'UdSSR', 'alpha2' => 'SU', 'alpha3' => 'SUN', 'numeric' => '810', 'tld' => '.su', 'ioc' => 'URS' ],
		[ 'name' => 'Uganda', 'alpha2' => 'UG', 'alpha3' => 'UGA', 'numeric' => '800', 'tld' => '.ug', 'ioc' => 'UGA' ],
		[ 'name' => 'Ukraine', 'alpha2' => 'UA', 'alpha3' => 'UKR', 'numeric' => '804', 'tld' => '.ua', 'ioc' => 'UKR' ],
		[ 'name' => 'Ungarn', 'alpha2' => 'HU', 'alpha3' => 'HUN', 'numeric' => '348', 'tld' => '.hu', 'ioc' => 'HUN' ],
		[ 'name' => 'United States Minor Outlying Islands', 'alpha2' => 'UM', 'alpha3' => 'UMI', 'numeric' => '581', 'tld' => '.um', 'ioc' => '' ],
		[ 'name' => 'Uruguay', 'alpha2' => 'UY', 'alpha3' => 'URY', 'numeric' => '858', 'tld' => '.uy', 'ioc' => 'URU' ],
		[ 'name' => 'Usbekistan', 'alpha2' => 'UZ', 'alpha3' => 'UZB', 'numeric' => '860', 'tld' => '.uz', 'ioc' => 'UZB' ],
		[ 'name' => 'Vanuatu', 'alpha2' => 'VU', 'alpha3' => 'VUT', 'numeric' => '548', 'tld' => '.vu', 'ioc' => 'VAN' ],
		[ 'name' => 'Vatikanstadt', 'alpha2' => 'VA', 'alpha3' => 'VAT', 'numeric' => '336', 'tld' => '.va', 'ioc' => '' ],
		[ 'name' => 'Venezuela', 'alpha2' => 'VE', 'alpha3' => 'VEN', 'numeric' => '862', 'tld' => '.ve', 'ioc' => 'VEN' ],
		[ 'name' => 'Vereinigte Arabische Emirate', 'alpha2' => 'AE', 'alpha3' => 'ARE', 'numeric' => '784', 'tld' => '.ae', 'ioc' => 'UAE' ],
		[ 'name' => 'USA', 'alpha2' => 'US', 'alpha3' => 'USA', 'numeric' => '840', 'tld' => '.us', 'ioc' => 'USA' ],
		[ 'name' => 'Großbritannien', 'alpha2' => 'GB', 'alpha3' => 'GBR', 'numeric' => '826', 'tld' => '.uk', 'ioc' => 'GBR' ],
		[ 'name' => 'Vietnam', 'alpha2' => 'VN', 'alpha3' => 'VNM', 'numeric' => '704', 'tld' => '.vn', 'ioc' => 'VIE' ],
		[ 'name' => 'Wallis und Futuna', 'alpha2' => 'WF', 'alpha3' => 'WLF', 'numeric' => '876', 'tld' => '.wf', 'ioc' => '' ],
		[ 'name' => 'Weihnachtsinsel', 'alpha2' => 'CX', 'alpha3' => 'CXR', 'numeric' => '162', 'tld' => '.cx', 'ioc' => '' ],
		[ 'name' => 'Westsahara', 'alpha2' => 'EH', 'alpha3' => 'ESH', 'numeric' => '732', 'tld' => '.eh', 'ioc' => '' ],
		[ 'name' => 'Zaire', 'alpha2' => 'ZR', 'alpha3' => 'ZAR', 'numeric' => '180', 'tld' => '', 'ioc' => '' ],
		[ 'name' => 'Zentralafrikanische Republik', 'alpha2' => 'CF', 'alpha3' => 'CAF', 'numeric' => '140', 'tld' => '.cf', 'ioc' => 'CAF' ],
		[ 'name' => 'Zypern', 'alpha2' => 'CY', 'alpha3' => 'CYP', 'numeric' => '196', 'tld' => '.cy', 'ioc' => 'CYP' ]
	];

	var $user;

	/**
	 * Constructor
	 */
	public function __construct()
	{
		// Benutzerdaten laden, wenn im Frontend jemand angemeldet ist.
		//
		// Früher stand hier die Konstante FE_USER_LOGGED_IN. Die gibt es in
		// Contao 5 nicht mehr; der Token-Prüfer beantwortet dieselbe Frage und
		// ist in 4.13 wie in 5 vorhanden
		$container = \Contao\System::getContainer();

		if($container !== null && $container->has('contao.security.token_checker') && $container->get('contao.security.token_checker')->hasFrontendUser())
		{
			$this->user = \Contao\FrontendUser::getInstance();
		}

		parent::__construct();
	}


	/**
	 * Liefert die eine Instanz dieser Klasse (Singleton).
	 *
	 * @return self
	 */
	public static function getInstance()
	{
		if (self::$instance === null)
		{
			self::$instance = new \Schachbulle\ContaoWertungsportalBundle\Helper\Helper();
		}

		return self::$instance;
	}

	/**
	 * Liefert den Alias der Spielerseite zurück, oder — mit $alias = false —
	 * die erzeugte URL.
	 *
	 * @param  bool   $alias true = nur das Alias, false = vollständige URL
	 * @return string        Leer, wenn die Seite nicht eingestellt ist
	 */
	public static function getSpielerseite($alias = true)
	{
		if(!empty($GLOBALS['TL_CONFIG']['wertungsportal_seite_spieler']))
		{
			$pageModel = \Contao\PageModel::findByPK($GLOBALS['TL_CONFIG']['wertungsportal_seite_spieler']);

			if($pageModel)
			{
				if($alias)
				{
					return $pageModel->row()['alias'];
				}
				else
				{
					// generateFrontendUrl() gibt es in Contao 5 nicht mehr.
					// PageModel::getFrontendUrl() liefert dasselbe und ist in
					// 4.13 wie in 5 vorhanden
					return $pageModel->getFrontendUrl();
				}
			}
		}

		return '';

	}

	/**
	 * Liefert den Alias der Turnierseite zurück, oder — mit $alias = false —
	 * die erzeugte URL.
	 *
	 * @param  bool   $alias true = nur das Alias, false = vollständige URL
	 * @return string        Leer, wenn die Seite nicht eingestellt ist
	 */
	public static function getTurnierseite($alias = true)
	{
		if(!empty($GLOBALS['TL_CONFIG']['wertungsportal_seite_turnier']))
		{
			$pageModel = \Contao\PageModel::findByPK($GLOBALS['TL_CONFIG']['wertungsportal_seite_turnier']);

			if($pageModel)
			{
				if($alias)
				{
					return $pageModel->row()['alias'];
				}
				else
				{
					// generateFrontendUrl() gibt es in Contao 5 nicht mehr.
					// PageModel::getFrontendUrl() liefert dasselbe und ist in
					// 4.13 wie in 5 vorhanden
					return $pageModel->getFrontendUrl();
				}
			}
		}

		return '';

	}

	/**
	 * Liefert den Alias der Vereinseite zurück, oder — mit $alias = false —
	 * die erzeugte URL.
	 *
	 * @param  bool   $alias true = nur das Alias, false = vollständige URL
	 * @return string        Leer, wenn die Seite nicht eingestellt ist
	 */
	public static function getVereinseite($alias = true)
	{
		if(!empty($GLOBALS['TL_CONFIG']['wertungsportal_seite_verein']))
		{
			$pageModel = \Contao\PageModel::findByPK($GLOBALS['TL_CONFIG']['wertungsportal_seite_verein']);

			if($pageModel)
			{
				if($alias)
				{
					return $pageModel->row()['alias'];
				}
				else
				{
					// generateFrontendUrl() gibt es in Contao 5 nicht mehr.
					// PageModel::getFrontendUrl() liefert dasselbe und ist in
					// 4.13 wie in 5 vorhanden
					return $pageModel->getFrontendUrl();
				}
			}
		}

		return '';

	}

	/**
	 * Liefert den Alias der Verbandseite zurück, oder — mit $alias = false —
	 * die erzeugte URL.
	 *
	 * @param  bool   $alias true = nur das Alias, false = vollständige URL
	 * @return string        Leer, wenn die Seite nicht eingestellt ist
	 */
	public static function getVerbandseite($alias = true)
	{
		if(!empty($GLOBALS['TL_CONFIG']['wertungsportal_seite_verband']))
		{
			$pageModel = \Contao\PageModel::findByPK($GLOBALS['TL_CONFIG']['wertungsportal_seite_verband']);

			if($pageModel)
			{
				if($alias)
				{
					return $pageModel->row()['alias'];
				}
				else
				{
					// generateFrontendUrl() gibt es in Contao 5 nicht mehr.
					// PageModel::getFrontendUrl() liefert dasselbe und ist in
					// 4.13 wie in 5 vorhanden
					return $pageModel->getFrontendUrl();
				}
			}
		}

		return '';

	}

	/**
	 * Zwischenspeicher für die generierten Seiten-URLs (pro Request)
	 */
	protected static $seitenUrlCache = array();

	/**
	 * Zwischenspeicher für das URL-Suffix (pro Request), null = noch nicht
	 * ermittelt
	 */
	protected static $urlSuffix = null;

	/**
	 * Liefert das URL-Suffix der Website, an das die Detailseiten ihre
	 * Adressen anhängen — meist „.html", je nach Startpunkt aber auch leer.
	 *
	 * Bis 1.44.0 stand „.html" fest im Code, an rund 40 Stellen. Auf
	 * schachbund.de stimmt das; eine Contao-Installation ohne Suffix (die
	 * Vorgabe seit Contao 5) bekam damit lauter Verweise ins Leere.
	 *
	 * Maßgeblich ist die Seite des laufenden Aufrufs (`$objPage`), sonst die
	 * eingestellte Spielerseite; `loadDetails()` holt das Suffix vom
	 * Startpunkt und — im alten Routing von Contao 4 — aus dem Parameter
	 * `contao.url_suffix`. Läßt sich beides nicht lesen, bleibt „.html".
	 *
	 * @return string Suffix mit Punkt, oder leer
	 */
	public static function urlSuffix()
	{
		if(self::$urlSuffix !== null) return self::$urlSuffix;

		$seite = $GLOBALS['objPage'] ?? null;

		if(!$seite instanceof \Contao\PageModel && !empty($GLOBALS['TL_CONFIG']['wertungsportal_seite_spieler']))
		{
			$seite = \Contao\PageModel::findByPk($GLOBALS['TL_CONFIG']['wertungsportal_seite_spieler']);
		}

		self::$urlSuffix = $seite instanceof \Contao\PageModel ? (string) $seite->loadDetails()->urlSuffix : '.html';

		return self::$urlSuffix;
	}

	/**
	 * Nimmt einer Seiten-URL das Suffix ab, damit sich Glieder anhängen
	 * lassen: aus „vereine.html" wird „vereine", aus „vereine" bleibt es.
	 *
	 * @param  string $url Generierte URL der Seite
	 * @return string      URL ohne Suffix
	 */
	protected static function ohneSuffix($url)
	{
		$suffix = self::urlSuffix();

		if($suffix !== '' && substr($url, -strlen($suffix)) === $suffix)
		{
			return substr($url, 0, -strlen($suffix));
		}

		return $url;
	}

	/**
	 * Liefert die generierte URL der Spielerseite OHNE das URL-Suffix als
	 * Basis für Modul-Links zurück; das Suffix hängt urlSuffix() wieder an. Im
	 * Gegensatz zum Alias enthält die generierte URL im Vorschaumodus das
	 * preview.php-Präfix, so dass Links und Formulare die Vorschau nicht mehr
	 * verlassen.
	 */
	public static function getSpielerseiteUrl()
	{
		if(!isset(self::$seitenUrlCache['spieler']))
		{
			self::$seitenUrlCache['spieler'] = self::ohneSuffix(self::getSpielerseite(false));
		}
		return self::$seitenUrlCache['spieler'];
	}

	/**
	 * Liefert die generierte URL der Turnierseite ohne URL-Suffix zurück (siehe getSpielerseiteUrl)
	 */
	public static function getTurnierseiteUrl()
	{
		if(!isset(self::$seitenUrlCache['turnier']))
		{
			self::$seitenUrlCache['turnier'] = self::ohneSuffix(self::getTurnierseite(false));
		}
		return self::$seitenUrlCache['turnier'];
	}

	/**
	 * Liefert die generierte URL der Vereinseite ohne URL-Suffix zurück (siehe getSpielerseiteUrl)
	 */
	public static function getVereinseiteUrl()
	{
		if(!isset(self::$seitenUrlCache['verein']))
		{
			self::$seitenUrlCache['verein'] = self::ohneSuffix(self::getVereinseite(false));
		}
		return self::$seitenUrlCache['verein'];
	}

	/**
	 * Liefert die generierte URL der Verbandseite ohne URL-Suffix zurück (siehe getSpielerseiteUrl)
	 */
	public static function getVerbandseiteUrl()
	{
		if(!isset(self::$seitenUrlCache['verband']))
		{
			self::$seitenUrlCache['verband'] = self::ohneSuffix(self::getVerbandseite(false));
		}
		return self::$seitenUrlCache['verband'];
	}

	/**
	 * Liest einen Parameter der Detailseiten aus der URL — unter Contao 5
	 * auch aus „auto_item".
	 *
	 * Die Detailseiten hängen ihren Wert als einzelnes Glied an die Seite an:
	 * `spieler/NU4005017.html`, `vereine/10614.html`, `verbaende/300.html`,
	 * `turniere/<code>.html`. Contao 4.13 macht daraus über den Hook
	 * `getPageIdFromUrl` (API::getParamsFromUrl) den Parameter, den das Modul
	 * liest — `id`, `zps` oder `code`. Den Hook gibt es in Contao 5 nicht mehr:
	 * Dort heißt ein einzelnes Glied immer `auto_item`, und ein Parameter, den
	 * kein Modul liest, endet auf der Fehlerseite 404 („Unused arguments").
	 * Bis 1.44.0 war damit unter Contao 5 keine einzige Detailseite erreichbar.
	 *
	 * Fehlt der gewünschte Parameter, gilt deshalb `auto_item`; der Wert wird
	 * unter dem gewünschten Namen gesetzt, damit ihn alle weiteren Zugriffe
	 * finden. Unter Contao 4.13 ist `auto_item` nach dem Hook nie gesetzt —
	 * dort ändert sich nichts.
	 *
	 * @param  string      $schluessel Name des Parameters (id, zps, code)
	 * @return string|null             Der Wert, oder null wenn weder er noch
	 *                                 auto_item in der URL steht
	 */
	public static function urlParameter($schluessel)
	{
		$wert = \Contao\Input::get($schluessel);
		if($wert !== null && $wert !== '') return $wert;

		$auto = \Contao\Input::get('auto_item');
		if($auto === null || $auto === '') return $wert;

		\Contao\Input::setGet($schluessel, $auto);

		return $auto;
	}

	/**
	 * Setzt die Parameter der Turnierseite aus den Gliedern der URL — für
	 * Contao 5.
	 *
	 * Die Turnierseite kennt drei Adressformen: `turniere/<code>.html`
	 * (Auswertung), `turniere/<code>/Ergebnisse.html` (Ergebnisse) und
	 * `turniere/<code>/<spieler-uuid>.html` (Spielberichtsbogen). Unter
	 * Contao 4.13 übersetzt sie der Hook getPageIdFromUrl in die Parameter
	 * `code`, `view` und `id`. Contao 5 liest zwei Glieder als Paar aus
	 * Schlüssel und Wert: Aus `<code>/Ergebnisse` wird ein Parameter namens
	 * `<code>` mit dem Wert „Ergebnisse", den kein Modul kennt — Fehlerseite
	 * 404. Hier werden solche Paare erkannt und übersetzt; das einzelne Glied
	 * der Auswertung kommt als auto_item (siehe urlParameter()).
	 *
	 * Die Adressen bleiben damit in beiden Fassungen dieselben — auch die von
	 * außen gesetzten Verweise. Übersetzt werden nur Schlüssel in der Form
	 * einer UUID, wie nu die Turniercodes vergibt — und seit 1.58.0 alte
	 * DeWIS-Codes, die in tl_wertungsportal_altcodes stehen.
	 *
	 * @return void
	 */
	public static function turnierParameterAusUrl()
	{
		self::urlParameter('code');

		// getUnusedRouteParameters() gibt es erst in Contao 5, getUnusedGet()
		// meldet dort bei jedem Aufruf eine Abkündigung. Der Aufruf geht über
		// den Adapter des Frameworks und die Prüfung über Reflection — beides,
		// damit PHPStan nicht gegen die gerade geladene Contao-Fassung urteilt
		$eingabe = \Contao\System::getContainer()->get('contao.framework')->getAdapter(\Contao\Input::class);
		$offen = (new \ReflectionClass(\Contao\Input::class))->hasMethod('getUnusedRouteParameters') ? $eingabe->getUnusedRouteParameters() : $eingabe->getUnusedGet();

		foreach($offen as $schluessel)
		{
			// Alter DeWIS-Code mit zweitem Glied (ab 1.58.0): „<code>/Ergebnisse"
			// oder „<code>/<DeWIS-Spielernummer>". Turnier::alterCode() leitet
			// weiter; die Spielernummer zählt dort nur als Hinweis auf den
			// alten Spielberichtsbogen
			if(!self::istUuid($schluessel) && \Schachbulle\ContaoWertungsportalBundle\Helper\Altcodes::nachCode((string) $schluessel))
			{
				$wert = (string) \Contao\Input::get($schluessel);
				\Contao\Input::setGet('code', $schluessel);
				\Contao\Input::setGet('view', 'results');
				if($wert !== 'Ergebnisse') \Contao\Input::setGet('id', $wert);
				continue;
			}

			// Archivturnier „A<Nummer>/Ergebnisse" (ab 2.0.0)
			if(preg_match('/^A\d+$/', (string) $schluessel) && 'Ergebnisse' === (string) \Contao\Input::get($schluessel))
			{
				\Contao\Input::setGet('code', $schluessel);
				\Contao\Input::setGet('view', 'results');
				continue;
			}

			if(!self::istUuid($schluessel)) continue;

			// Der Lesezugriff streicht den Parameter aus der Liste der unbenutzten
			$wert = (string) \Contao\Input::get($schluessel);

			if($wert === 'Ergebnisse')
			{
				\Contao\Input::setGet('code', $schluessel);
				\Contao\Input::setGet('view', 'results');
			}
			elseif(self::istUuid($wert))
			{
				\Contao\Input::setGet('code', $schluessel);
				\Contao\Input::setGet('id', $wert);
				\Contao\Input::setGet('view', 'results');
			}
		}
	}

	/**
	 * Prüft, ob ein Wert die Form einer UUID hat (8-4-4-4-12 Hexziffern).
	 *
	 * @param  mixed $wert Zu prüfender Wert
	 * @return bool        true bei einer UUID, false für alles andere
	 */
	public static function istUuid($wert)
	{
		return is_string($wert) && preg_match('/^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/i', $wert) === 1;
	}

	// ─────────────────────────────────────────────
	//  Funktion Gesperrt
	//  Für Gäste der Website Karteisperre = TRUE setzen
	// ─────────────────────────────────────────────
	public static function Gesperrt()
	{
		$mitglied = self::getMitglied(); // Daten des aktuellen Mitgliedes laden

		// Sperrstatus festlegen
		if(!empty($GLOBALS['TL_CONFIG']['wertungsportal_karteisperre_gaeste'])) $gesperrt = $mitglied->id ? false : true;
		else $gesperrt = false;
		
		return $gesperrt;
	}

	public static function getMitglied()
	{
		return \Contao\FrontendUser::getInstance(); //$this->user;
	}

	/**
	 * Fügt in der Rückgabe der Wertungsportal-API die aktuellen FIDE-Daten hinzu.
	 *
	 * Ergänzt werden Elo, Titel und Nation sowie die Wertungen für Schnell- und
	 * Blitzschach. Die Schnittstelle von nu kennt nur die Standard-Elo und die
	 * ist dort oft veraltet; maßgeblich ist die eigene Tabelle
	 * tl_wertungsportal_elo aus dem XML-Import der FIDE.
	 *
	 * ACHTUNG: Der Aufruf sitzt in API::autoQuery VOR dem Ablegen im
	 * Zwischenspeicher — die Werte wandern also mit in den gespeicherten Satz.
	 * Ein neu hinzugekommenes Feld fehlt deshalb in allen Einträgen, die vor
	 * der Änderung entstanden sind, bis diese ablaufen.
	 *
	 * @param  array $result API-Antwort
	 * @param  array $params Parameter der Abfrage; nur 'funktion' wird gelesen
	 * @return array         Antwort mit ergänzten fide*-Feldern; bei allen
	 *                       anderen Funktionen unverändert
	 */
	public static function setFIDEDaten($result, $params)
	{
		switch($params['funktion'])
		{
			case 'Spielerliste': // Spielerliste einer Suche
			case 'Vereinsliste': // Spielerliste eines Vereins
				// FIDE-Daten für alle Spieler in einem Rutsch laden statt je Spieler einzeln
				$fideids = array();
				for($x = 0; $x < count($result['body']['data']); $x++)
				{
					if(!empty($result['body']['data'][$x]['fideId'])) $fideids[] = $result['body']['data'][$x]['fideId'];
				}
				$fideliste = self::getFIDEDatenListe($fideids);
				$leer = self::leererFIDESatz();

				for($x = 0; $x < count($result['body']['data']); $x++)
				{
					$fideid = isset($result['body']['data'][$x]['fideId']) ? $result['body']['data'][$x]['fideId'] : false;
					$fide = $fideid && isset($fideliste[$fideid]) ? $fideliste[$fideid] : $leer;
					$result['body']['data'][$x]['fideElo'] = $fide['elo'];
					$result['body']['data'][$x]['fideTitle'] = $fide['titel'];
					$result['body']['data'][$x]['fideNation'] = $fide['land'];
					$result['body']['data'][$x]['fideEloRapid'] = $fide['eloSchnell'];
					$result['body']['data'][$x]['fideEloBlitz'] = $fide['eloBlitz'];
				}
				break;
			case 'Karteikarte': // Karteikarte eines Spielers nach nu-ID
				$fideid = isset($result['body']['fideId']) ? $result['body']['fideId'] : false;
				$fide = self::getFIDEDatenLokal($fideid);
				$result['body']['fideElo'] = $fide['elo'];
				$result['body']['fideTitle'] = $fide['titel'];
				$result['body']['fideNation'] = $fide['land'];
				$result['body']['fideEloRapid'] = $fide['eloSchnell'];
				$result['body']['fideEloBlitz'] = $fide['eloBlitz'];
				break;
			default:
		}
		return $result;
	}

	/**
	 * Liefert den leeren FIDE-Satz — eine Person ohne Eintrag in der Elo-Tabelle.
	 *
	 * Eigene Methode, damit die leere Form an EINER Stelle steht: Kommt ein
	 * Feld hinzu, fehlt es sonst irgendwo, und der Aufrufer bekommt für
	 * unbekannte Spieler eine Warnung statt eines leeren Wertes.
	 *
	 * @return array Alle FIDE-Felder mit Leerwert
	 */
	public static function leererFIDESatz()
	{
		return array('land' => '', 'elo' => '', 'titel' => '', 'eloSchnell' => '', 'eloBlitz' => '');
	}

	/**
	 * Liefert die Datensätze einer API-Antwort — immer als Array.
	 *
	 * **Warum nötig:** `$result['body']` ist nur bei einer gültigen Antwort ein
	 * Array. Antwortet die Schnittstelle mit einer HTML-Fehlerseite (etwa
	 * HTTP 503), steht dort eine ZEICHENKETTE, und ein Zugriff wie
	 * `$result['body']['data'][0]` ist in PHP 8 ein TypeError — also HTTP 500
	 * für den Besucher. Genau so ist am 16.08.2026 die Vereinsseite
	 * ausgefallen, während nu nicht erreichbar war.
	 *
	 * Auch die Notreserve aus dem örtlichen Bestand kann leer sein; ein leeres
	 * Array ist dann die richtige Antwort, kein Fehler.
	 *
	 * @param  mixed $result Antwort im Format der Schnittstelle
	 * @return array         Datensätze, leer wenn keine vorliegen
	 */
	public static function datensaetze($result)
	{
		if(!is_array($result)) return array();
		if(!isset($result['body']) || !is_array($result['body'])) return array();
		if(!isset($result['body']['data']) || !is_array($result['body']['data'])) return array();

		return $result['body']['data'];
	}

	/**
	 * Baut aus einer Zeile der Tabelle tl_wertungsportal_elo den FIDE-Satz.
	 *
	 * Eine 0 in einer der Wertungsspalten heißt bei FIDE „keine Wertung", nicht
	 * „Wertung null" — deshalb wird sie zum Leerstring. Sonst stünde in der
	 * Ausgabe eine 0, die wie eine echte Zahl aussieht.
	 *
	 * @param  object $objPlayer Datenbankzeile mit country, rating, title,
	 *                           rapid_rating und blitz_rating
	 * @return array             Feldform wie leererFIDESatz()
	 */
	protected static function fideSatz($objPlayer)
	{
		return array
		(
			'land'       => $objPlayer->country,
			'elo'        => $objPlayer->rating ? $objPlayer->rating : '',
			'titel'      => $objPlayer->title,
			'eloSchnell' => $objPlayer->rapid_rating ? $objPlayer->rapid_rating : '',
			'eloBlitz'   => $objPlayer->blitz_rating ? $objPlayer->blitz_rating : ''
		);
	}

	/**
	 * Lädt die FIDE-Daten (Nation, Elo, Titel, Schnell- und Blitz-Elo) einer
	 * einzelnen FIDE-ID aus der örtlichen Tabelle tl_wertungsportal_elo.
	 *
	 * @param  int|string|false $fideid FIDE-ID, leer/false für „keine"
	 * @return array                    Feldform wie leererFIDESatz(); für
	 *                                  unbekannte IDs sind alle Felder leer
	 */
	public static function getFIDEDatenLokal($fideid)
	{
		$fide = self::leererFIDESatz();
		if($fideid)
		{
			// FIDE-ID in lokaler Datenbank suchen
			$objPlayer = \Contao\Database::getInstance()->prepare("SELECT * FROM tl_wertungsportal_elo WHERE fideid = ?")
			                                     ->execute($fideid);
			if($objPlayer->numRows)
			{
				$fide = self::fideSatz($objPlayer);
			}
		}
		return $fide;
	}

	/**
	 * Lädt die FIDE-Daten (Nation, Elo, Titel, Schnell- und Blitz-Elo) für
	 * mehrere FIDE-IDs in einem Rutsch aus der örtlichen Tabelle
	 * tl_wertungsportal_elo — vermeidet die Einzelabfrage je Spieler bei
	 * großen Listen. Abgefragt wird in Blöcken zu 500 IDs; die Methode liest
	 * nur.
	 *
	 * Die IDs gehen AUSGEPACKT an execute() (`...$chunk`), wie in
	 * getBlacklist(): Ein einzelnes Array packt nur Contao 4.13 selbst aus,
	 * Contao 5 bindet es als EINEN serialisierten Parameter. Bis 1.43.0 fand
	 * die Abfrage unter Contao 5 deshalb nichts (eine ID) oder scheiterte mit
	 * einer Ausnahme (mehrere IDs).
	 *
	 * @param     array $fideids  FIDE-IDs (leere Werte werden ignoriert,
	 *                            doppelte zusammengefasst)
	 * @return    array           FIDE-ID => Feldform wie leererFIDESatz();
	 *                            unbekannte IDs fehlen im Ergebnis, ohne
	 *                            verwertbare ID ein leeres Array
	 */
	public static function getFIDEDatenListe($fideids)
	{
		$liste = array();

		// Leere Werte entfernen, Duplikate zusammenfassen
		$fideids = array_values(array_unique(array_filter((array) $fideids)));
		if(!count($fideids)) return $liste;

		// Blockweise laden, um sehr lange IN-Listen zu vermeiden
		foreach(array_chunk($fideids, 500) as $chunk)
		{
			$platzhalter = implode(',', array_fill(0, count($chunk), '?'));
			$objPlayer = \Contao\Database::getInstance()->prepare("SELECT fideid, country, rating, title, rapid_rating, blitz_rating FROM tl_wertungsportal_elo WHERE fideid IN ($platzhalter)")
			                                     ->execute(...$chunk);
			while($objPlayer->next())
			{
				$liste[$objPlayer->fideid] = self::fideSatz($objPlayer);
			}
		}

		return $liste;
	}

	/**
	 * Liefert den direkt übergeordneten Verband zu einer Vereins-VKZ als
	 * VKZ + Name. Aus den ersten drei Stellen der (fünfstelligen) Vereins-VKZ
	 * werden Kandidaten von spezifisch nach allgemein gebildet und der ERSTE
	 * lokal existierende Verband genommen — Beispiel Verein 55223:
	 * 1. Kreis 552, sonst 2. Bezirk 550, sonst 3. Landesverband 500.
	 * Existiert wider Erwarten keiner davon, wird als letzter Fallback der
	 * Deutsche Schachbund (000) zurückgegeben.
	 * Verbände liegen in tl_wertungsportal_clubs 3-stellig oder 5-stellig
	 * (?00-Auffüllung) vor.
	 *
	 * Gibt es beide, gewinnt die fünfstellige Zeile (ab 1.56.0). Sie stammt
	 * aus der Verbandsstruktur von nu; eine dreistellige kann aus dem
	 * CSV-Vereinsimport kommen und einen anderen Verband meinen: Die
	 * Mitgliederverwaltung führt den „Kreis Esslingen/Göppingen" mit der
	 * VereinNr C03, der Nummer seines Bezirks. Bis 1.55.1 nahm die Abfrage
	 * ohne Sortierung die erste Zeile, und die Karteikarte zeigte bei allen
	 * Vereinen des Bezirks Neckar-Fils den Kreis.
	 *
	 * @param     String $vkz  VKZ des Vereins
	 * @return    array        array('vkz' => '552', 'name' => '...')
	 */
	public static function getVerband($vkz)
	{
		$vkz = (string) $vkz;

		// Kandidaten von spezifisch (Kreis) nach allgemein (Landesverband);
		// Duplikate zusammenfassen, Reihenfolge erhalten
		$kandidaten = array_values(array_unique(array
		(
			substr($vkz, 0, 3),           // Kreis, z. B. 552
			substr($vkz, 0, 2).'0',       // Bezirk, z. B. 550
			substr($vkz, 0, 1).'00',      // Landesverband, z. B. 500
		)));

		foreach($kandidaten as $kand)
		{
			if(strlen($kand) < 3) continue;

			$objClub = \Contao\Database::getInstance()->prepare("SELECT clubName FROM tl_wertungsportal_clubs WHERE clubVkz = ? OR clubVkz = ? ORDER BY clubVkz = ? DESC, id")
			                                   ->limit(1)
			                                   ->execute($kand, $kand.'00', $kand.'00');

			if($objClub->numRows) return array('vkz' => $kand, 'name' => $objClub->clubName);
		}

		// Harter Fallback: Deutscher Schachbund
		return array('vkz' => '000', 'name' => 'Deutscher Schachbund');
	}

	/**
	 * Zwischenspeicher für bereits geprüfte Blacklist-IDs (pro Request)
	 */
	protected static $blacklistCache = array();

	/**
	 * Prüft nu-Personen-IDs gegen die Blacklist (tl_wertungsportal_persons,
	 * Feld blocked) und liefert die gesperrten IDs als Array id => true
	 * zurück — eine Bulk-Abfrage statt Einzelabfragen je Spieler.
	 * Gesperrte Personen dürfen in keiner Ausgabe der Website erscheinen.
	 *
	 * @param     array $nuIds  nu-Personen-IDs (leere Werte werden ignoriert)
	 * @return    array         nuLigaPersonId => true für gesperrte Personen
	 */
	/**
	 * Liefert ALLE gesperrten nu-Nummern als Nachschlagewerk.
	 *
	 * Gegenstück zu getBlacklist() für Massenverarbeitung: Wer 100.000 Zeilen
	 * einer Exportdatei prüfen muss, fragt nicht blockweise nach, sondern holt
	 * einmal die (naturgemäß kurze) Sperrliste und schlägt darin nach.
	 *
	 * @return array nu-Nummer => true; leer, wenn nichts gesperrt ist oder die
	 *               Spalte blocked noch fehlt (vor contao:migrate)
	 */
	public static function alleGesperrten()
	{
		static $spalteVorhanden = null;
		if($spalteVorhanden === null) $spalteVorhanden = \Contao\Database::getInstance()->fieldExists('blocked', 'tl_wertungsportal_persons');
		if(!$spalteVorhanden) return array();

		$gesperrt = array();

		$objPersonen = \Contao\Database::getInstance()->execute("SELECT nuLigaPersonId FROM tl_wertungsportal_persons WHERE blocked = '1' AND nuLigaPersonId != ''");

		while($objPersonen->next())
		{
			$gesperrt[(string) $objPersonen->nuLigaPersonId] = true;
		}

		return $gesperrt;
	}

	/**
	 * Ermittelt, welche der übergebenen nu-Nummern gesperrt sind.
	 *
	 * Nachgefragt werden nur Nummern, die in diesem Seitenaufruf noch nicht
	 * geprüft wurden; das Ergebnis bleibt im Request-Cache. Listen, Karteikarte
	 * und Insert-Tags derselben Seite teilen sich so die Abfragen. Abgefragt
	 * wird in Blöcken zu 500 Nummern.
	 *
	 * Die Nummern gehen AUSGEPACKT an execute() (`...$chunk`). Contao 4.13 hat
	 * ein einzelnes Array noch selbst ausgepackt, Contao 5 serialisiert es zu
	 * einem einzigen Parameter. Bis 1.42.1 war unter Contao 5 dadurch niemand
	 * gesperrt — gefunden mit dem Prüfstand der Insert-Tags in Contao 5.7.
	 *
	 * @param  array|string $nuIds nu-Nummern; leere Werte zählen nicht
	 * @return array               nu-Nummer => true für jede gesperrte Nummer
	 *                             der Anfrage; leer, solange die Spalte blocked
	 *                             fehlt (vor contao:migrate)
	 */
	public static function getBlacklist($nuIds)
	{
		// Die Spalte blocked existiert erst nach contao:migrate —
		// bis dahin gibt es keine Sperren (kein SQL-Fehler im Frontend)
		static $spalteVorhanden = null;
		if($spalteVorhanden === null) $spalteVorhanden = \Contao\Database::getInstance()->fieldExists('blocked', 'tl_wertungsportal_persons');
		if(!$spalteVorhanden) return array();

		$nuIds = array_values(array_unique(array_filter((array) $nuIds)));

		// Noch nicht geprüfte IDs ermitteln
		$offen = array();
		foreach($nuIds as $id)
		{
			if(!array_key_exists((string) $id, self::$blacklistCache)) $offen[] = (string) $id;
		}

		// Offene IDs blockweise abfragen und Ergebnis im Request-Cache merken
		if(count($offen))
		{
			foreach($offen as $id) self::$blacklistCache[$id] = false;

			foreach(array_chunk($offen, 500) as $chunk)
			{
				$platzhalter = implode(',', array_fill(0, count($chunk), '?'));
				$objPerson = \Contao\Database::getInstance()->prepare("SELECT nuLigaPersonId FROM tl_wertungsportal_persons WHERE blocked = '1' AND nuLigaPersonId IN ($platzhalter)")
				                                     ->execute(...$chunk);
				while($objPerson->next())
				{
					self::$blacklistCache[(string) $objPerson->nuLigaPersonId] = true;
				}
			}
		}

		// Gesperrte IDs der angefragten Liste zurückgeben
		$liste = array();
		foreach($nuIds as $id)
		{
			if(!empty(self::$blacklistCache[(string) $id])) $liste[(string) $id] = true;
		}

		return $liste;
	}

	/**
	 * Prüft eine einzelne nu-Personen-ID gegen die Blacklist
	 *
	 * @param     String $nuId  nu-Personen-ID
	 * @return    bool          true, wenn die Person gesperrt ist
	 */
	public static function istGeblockt($nuId)
	{
		if(!$nuId) return false;

		return count(self::getBlacklist(array($nuId))) > 0;
	}

	/**
	 * Leitet auf die im System definierte 404-Seite weiter
	 */
	public static function get404($fehler = '')
	{
		throw new \Contao\CoreBundle\Exception\PageNotFoundException('Page not found: '.\Contao\Environment::get('uri'));
	}

	/**
	 * Liefert die Adresse eines mitgelieferten Platzhalterbildes.
	 *
	 * Gebraucht wird das, solange in den Einstellungen kein Standardbild
	 * ausgewählt ist — was in einer frischen Installation der Normalfall ist,
	 * weil dafür erst eine Datei in die Dateiverwaltung hochgeladen werden
	 * müsste. Die SVG-Dateien liegen im Bundle und damit AUSSERHALB der
	 * Dateiverwaltung; sie laufen deshalb bewusst an der Bilderzeugung vorbei
	 * und werden im Template unmittelbar als <img> eingebunden.
	 *
	 * @param  string $art 'verein' oder 'spieler'
	 *
	 * @return string Absolute Adresse ab dem Wurzelverzeichnis der Website
	 *                (setzt assets:install voraus)
	 */
	public static function platzhalterbild($art)
	{
		$dateien = array
		(
			'verein'  => 'standard-verein.svg',
			'spieler' => 'standard-spieler.svg',
		);

		$datei = isset($dateien[$art]) ? $dateien[$art] : $dateien['verein'];

		// Ausdrücklich absolut: Die Vereinsseite wird unter
		// /vereine/30066.html ausgeliefert, ein relativer Pfad landete dort im
		// Unterverzeichnis. Dass die Contao-Layouts ein <base> mitgeben, ist
		// kein Verlass — es lässt sich abschalten
		return rtrim((string) \Contao\Environment::get('path'), '/').'/bundles/contaowertungsportal/images/'.$datei;
	}

	/**
	 * Liest eine Bildgrößen-Einstellung und gibt sie in der Form zurück, die
	 * der Figure-Builder erwartet.
	 *
	 * Die Einstellungen sind serialisierte Arrays. Ist noch nichts gespeichert,
	 * liefert TL_CONFIG null — und ein `unserialize(null)` erzeugt erst eine
	 * Warnung und dann ein `false`, mit dem setSize() nichts anfangen kann.
	 *
	 * @param  string $einstellung Name der Einstellung in TL_CONFIG
	 *
	 * @return array|null Größenangabe, oder null für „keine Vorgabe"
	 */
	public static function bildgroesse($einstellung)
	{
		$wert = $GLOBALS['TL_CONFIG'][$einstellung] ?? null;

		if(empty($wert)) return null;

		$groesse = \Contao\StringUtil::deserialize($wert);

		return is_array($groesse) ? $groesse : null;
	}

	// Karteizuweisung() ist am 03.08.2026 entfallen: Die Methode las
	// tl_dwz_spi — eine Tabelle des abgelösten DeWIS-Bundles, die es in einer
	// Installation ohne dieses gar nicht gibt — und wurde von nirgendwo im
	// Bundle aufgerufen.

	/**
	 * Gibt den Status der Karteikartensperre einer Person zurück.
	 *
	 * @param  int|string $id Kennziffer der Person
	 * @return bool           true, wenn die Karteikarte gesperrt ist
	 */
	public static function Karteisperre($id)
	{
		$objCheckUser = \Contao\Database::getInstance()->prepare('SELECT dewisCard FROM tl_member WHERE id=?')
		                                        ->execute($id);
		return $objCheckUser->dewisCard;
	}

	/**
	 * Meldet, ob eine VKZ einen Verband bezeichnet und keinen Verein.
	 *
	 * Die VKZ ist fünfstellig und gegliedert: erste Stelle Landesverband,
	 * Stelle 2–3 Bezirk, Stelle 4–5 Verein (10102 = Baden, Bezirk 01, Verein
	 * 02). Organisationseinheiten haben an den Vereinsstellen Nullen — daran
	 * sind sie zu erkennen: 10000 Badischer Schachverband, 10100 Bezirk
	 * Mannheim. Verkürzte Schreibweisen wie „300" für 30000 zählen ebenso.
	 *
	 * Zwei Sonderfälle kommen aus der Schnittstelle: L0001 und M0001.
	 *
	 * **Jede dreistellige Kennziffer ist ein Verband** (ab 1.55.1): Die
	 * Verbandsnavigation verlinkt auf die Vereinsseite mit der dreistelligen
	 * Verbandsnummer („Vereine" hinter 284 Maindreieck → /verein/284). Bis
	 * 1.55.0 galt nur die Endung „00" — „100" war damit ein Verband, „284"
	 * aber nicht: Die Seite holte die Mitglieder per Präfixsuche und zeigte
	 * sie unter dem Namen des ersten Treffers (SV Würzburg).
	 *
	 * Diese Regel stand bisher nur in API::Verbandsliste(); sie liegt jetzt
	 * hier, damit Anzeige und Aufteilung nicht auseinanderlaufen können.
	 *
	 * @param  string $vkz Vereins- oder Verbandskennziffer
	 * @return bool        true = Verband/Bezirk, false = Verein
	 */
	public static function istVerband($vkz)
	{
		$vkz = (string) $vkz;

		if($vkz === '') return false;
		if($vkz === 'L0001' || $vkz === 'M0001') return true;
		if(strlen($vkz) === 3) return true;

		return substr($vkz, -2) === '00';
	}

	/**
	 * Schreibt eine Zeile ins Systemprotokoll (tl_log).
	 *
	 * Ersetzt `\System::log()`, das es in Contao 5 nicht mehr gibt, und die
	 * Konstanten TL_GENERAL/TL_ERROR, die mit ihm verschwunden sind. Geschrieben
	 * wird über den Monolog-Kanal `contao`; den gibt es in 4.13 und in 5
	 * gleichermaßen.
	 *
	 * Ein klemmendes Protokoll darf nie den Aufrufer zu Fall bringen — deshalb
	 * fängt die Methode alles ab und schweigt im Zweifel.
	 *
	 * **Fallstrick, hier abgefangen:** `ContaoContext` wirft eine Ausnahme,
	 * wenn der Methodenname leer ist („The function name in the Contao context
	 * must not be empty"). Zusammen mit dem try/catch unten hieße das: Die
	 * Zeile verschwindet stillschweigend. Ein leerer Name wird deshalb durch
	 * den Bundle-Namen ersetzt, statt den Eintrag zu verlieren.
	 *
	 * @param string $text    Meldung
	 * @param string $methode Herkunft, üblicherweise __METHOD__
	 * @param string $art     'GENERAL', 'ERROR', 'CRON' … (Konstanten von
	 *                        ContaoContext); unbekannte Werte werden zu GENERAL
	 */
	public static function systemlog($text, $methode = '', $art = 'GENERAL')
	{
		try
		{
			$container = \Contao\System::getContainer();
			if($container === null || !$container->has('monolog.logger.contao')) return;

			$methode = trim((string) $methode);
			if($methode === '') $methode = 'Wertungsportal';

			$kontext = new \Contao\CoreBundle\Monolog\ContaoContext($methode, (string) $art);
			$logger = $container->get('monolog.logger.contao');

			// ERROR bekommt auch in Monolog die höhere Stufe, damit die Zeile
			// in einer nach Schweregrad gefilterten Ansicht auftaucht
			if($art === \Contao\CoreBundle\Monolog\ContaoContext::ERROR) $logger->error((string) $text, array('contao' => $kontext));
			else $logger->info((string) $text, array('contao' => $kontext));
		}
		catch(\Throwable $e)
		{
			// Ein klemmendes Protokoll darf keinen Vorgang verhindern
		}
	}

	/**
	 * Hängt eine Zeile an eine eigene Protokolldatei unter `var/logs` an.
	 *
	 * Ersetzt `self::protokoll()`, das es in Contao 5 nicht mehr gibt. Absichtlich
	 * kein Umweg über das Systemprotokoll: Die Meldungen der Schnittstelle sind
	 * Fließtext für die Fehlersuche und würden in tl_log zwischen hunderten
	 * Cron-Zeilen untergehen.
	 *
	 * @param string $text  Meldung; Zeilenumbrüche bleiben erhalten
	 * @param string $datei Dateiname unterhalb von `var/logs`
	 */
	public static function protokoll($text, $datei)
	{
		try
		{
			$verzeichnis = self::logverzeichnis();
			if($verzeichnis === '') return;

			$datei = basename((string) $datei);
			if($datei === '') return;

			@file_put_contents($verzeichnis.'/'.$datei, '['.date('d.m.Y H:i:s').'] '.$text."\n", FILE_APPEND | LOCK_EX);
		}
		catch(\Throwable $e)
		{
			// Ein klemmendes Protokoll darf keinen Vorgang verhindern
		}
	}

	/**
	 * Liefert das Wurzelverzeichnis der Contao-Installation.
	 *
	 * Ersetzt `TL_ROOT` und `$_SERVER['DOCUMENT_ROOT']`. Die Konstante gibt es
	 * in Contao 5 nicht mehr, und der DOCUMENT_ROOT steht auf der Kommandozeile
	 * gar nicht zur Verfügung — beides zusammen machte die alten
	 * Download-Skripte unbrauchbar.
	 *
	 * `TL_ROOT` bleibt als zweiter Weg stehen: Der Aufruf ist mit `defined()`
	 * abgesichert und hilft in 4.13, wenn der Container noch nicht steht.
	 *
	 * @return string Vollständiger Pfad ohne Schrägstrich am Ende,
	 *                '' wenn er sich nicht ermitteln läßt
	 */
	public static function projektpfad()
	{
		try
		{
			$container = \Contao\System::getContainer();

			if($container && $container->hasParameter('kernel.project_dir'))
			{
				return rtrim((string) $container->getParameter('kernel.project_dir'), '/\\');
			}
		}
		catch(\Throwable $e)
		{
			// Kein Container: unten weiter
		}

		if(\defined('TL_ROOT')) return rtrim((string) TL_ROOT, '/\\');

		return '';
	}

	/**
	 * Liefert das beschreibbare Protokollverzeichnis der Installation.
	 *
	 * @return string Vollständiger Pfad ohne Schrägstrich am Ende,
	 *                '' wenn kein Verzeichnis nutzbar ist
	 */
	public static function logverzeichnis()
	{
		$wurzel = self::projektpfad();
		if($wurzel === '') return '';

		$verzeichnis = $wurzel.'/var/logs';

		if(!is_dir($verzeichnis) && !@mkdir($verzeichnis, 0775, true)) return '';
		if(!is_writable($verzeichnis)) return '';

		return $verzeichnis;
	}

	/**
	 * Prüft, ob die laufende Anfrage zum Backend gehört.
	 *
	 * Ersetzt die Konstante `TL_MODE`, die es in Contao 5 nicht mehr gibt. Der
	 * Weg über den ScopeMatcher kostet deutlich mehr Zeilen als das frühere
	 * `TL_MODE == 'BE'`, deshalb steht er hier einmal für das ganze Bundle:
	 * die sieben Frontend-Module brauchen ihn für ihren Backend-Platzhalter,
	 * die config.php für das Backend-Stilblatt.
	 *
	 * @return bool true bei einer Backend-Anfrage. Ohne Container oder ohne
	 *              laufende Anfrage — auf der Kommandozeile, im Prüfstand —
	 *              gilt die Anfrage als NICHT im Backend: Dort wird weder ein
	 *              Platzhalter noch ein Stilblatt gebraucht
	 */
	public static function istBackend()
	{
		$container = \Contao\System::getContainer();

		if($container === null || !$container->has('request_stack') || !$container->has('contao.routing.scope_matcher'))
		{
			return false;
		}

		$request = $container->get('request_stack')->getCurrentRequest();

		return $request !== null && $container->get('contao.routing.scope_matcher')->isBackendRequest($request);
	}

	/**
	 * Liefert den Teil einer Verbands-VKZ, mit dem die zugehörigen Vereine
	 * beginnen.
	 *
	 * Die nachlaufenden Nullen einer Verbands-VKZ stehen für „alles darunter":
	 * 30000 und die Kurzform 300 werden beide zu „3" — die Berliner Vereine
	 * heißen 30001, 30002 und so fort. Der Bezirk 10100 wird zu „101" und
	 * fasst damit 10101, 10102 … zusammen.
	 *
	 * @param  string $vkz Verbands-VKZ, ganz oder verkürzt
	 * @return string      Präfix; leer bei „00000" (dann ist alles gemeint)
	 */
	public static function vkzPraefix($vkz)
	{
		return rtrim((string) $vkz, '0');
	}

	/**
	 * Ergänzt eine verkürzte Verbands-VKZ auf die volle Fünfstelligkeit.
	 * Aus „300" wird „30000" — unter dieser Kennziffer steht der Verband in
	 * der Vereinsliste der Schnittstelle.
	 *
	 * @param  string $vkz Verbands-VKZ, ganz oder verkürzt
	 * @return string      Fünfstellige Fassung (Sonderfälle unverändert)
	 */
	public static function vkzVoll($vkz)
	{
		$vkz = (string) $vkz;

		if($vkz === 'L0001' || $vkz === 'M0001') return $vkz;

		return str_pad($vkz, 5, '0');
	}

	/**
	 * Liefert die Kennziffer, unter der ein Verband in der Vereinsliste von nu
	 * und im Vereinsbestand tatsächlich steht (ab 1.64.3).
	 *
	 * Gewöhnlich ist das die fünfstellige Fassung (300 → 30000). Für den DBSB
	 * (L00) und die Schwalbe (M00) ist es L0001 bzw. M0001, siehe
	 * SONDERVERBAENDE — unter L0000 lieferte die Namensabfrage nichts, und
	 * die Verbandsrangliste hieß „Unbekannter Verband".
	 *
	 * vkzVoll() bleibt bewusst unverändert: Die Vereinsseite /verein/L00
	 * zeigt L0001 als Untergliederung mit den Mitgliedern; hielte sie L0001
	 * für den Verband selbst, verschwände dieser Verweis.
	 *
	 * @param  string $vkz Verbands-VKZ, ganz oder verkürzt (L00 wie L0000)
	 * @return string      Kennziffer des Eintrags bei nu
	 */
	public static function verbandseintrag($vkz)
	{
		$voll = self::vkzVoll($vkz);

		return self::SONDERVERBAENDE[$voll] ?? $voll;
	}

	/**
	 * Liefert die Gliederungsebene einer Verbands-VKZ.
	 *
	 * Die Kennziffer ist gestaffelt: erste Stelle Landesverband, Stelle 2–3
	 * Bezirk, Stelle 4–5 Verein. Daraus ergibt sich die Ebene, mit der die
	 * Ausgaben einrücken (dieselben Stufen wie in der Verbandsnavigation).
	 *
	 * @param  string $vkz Verbands-VKZ, ganz oder verkürzt
	 * @return int         0 = DSB, 1 = Landesverband, 2 = Bezirk, 3 = darunter
	 */
	public static function verbandsebene($vkz)
	{
		$vkz = self::vkzVoll($vkz);

		if($vkz === '00000') return 0;
		if(substr($vkz, 1, 4) === '0000') return 1;
		if(substr($vkz, 3, 2) === '00') return 2;

		return 3;
	}

	/**
	 * Liefert die Kette einer Kennziffer bis hinauf zum DSB.
	 *
	 * Aus 10102 (SC Viernheim) wird 10102 → 10100 (Bezirk Mannheim) → 10000
	 * (Badischer Schachverband) → 00000 (DSB). Gedacht für Zuständigkeiten:
	 * Ist für die Kennziffer selbst niemand eingetragen, gilt der nächste
	 * darüber.
	 *
	 * Seit 1.53.0 mit Zwischenstufe (erste zwei Stellen + 000): Bayern und
	 * Sachsen gliedern eine Ebene tiefer — unter dem Bezirk Schwaben (27000)
	 * liegt der Kreis Augsburg (27100), unter dem Bezirk Leipzig (F1000) die
	 * Stadt Leipzig (F1500). Vorher sprang die Kette von 27100 direkt zu
	 * 20000, und der Bezirksreferent wurde nie gefunden. In den übrigen
	 * Landesverbänden fällt die Zwischenstufe mit dem Landesverband zusammen
	 * (10000) und verschwindet als Wiederholung.
	 *
	 * Seit 1.64.3 folgt auf L0000 und M0000 der Eintrag L0001 bzw. M0001
	 * (SONDERVERBAENDE): Der Referent des DBSB ist unter L0001 eingetragen,
	 * die Verbandsrangliste fragt aber nach L00 — vorher sprang die Kette
	 * von L0000 direkt zum DSB.
	 *
	 * @param  string $vkz Kennziffer, ganz oder verkürzt
	 * @return array       Kennziffern von unten nach oben, ohne Wiederholungen
	 */
	public static function vkzKette($vkz)
	{
		$vkz = self::vkzVoll($vkz);
		$kette = array($vkz);

		if(isset(self::SONDERVERBAENDE[$vkz])) $kette[] = self::SONDERVERBAENDE[$vkz];

		if(strlen($vkz) === 5)
		{
			$kette[] = substr($vkz, 0, 3).'00';   // Bezirk (in Bayern/Sachsen: Kreis)
			$kette[] = substr($vkz, 0, 2).'000';  // Bezirk in Bayern/Sachsen
			$kette[] = substr($vkz, 0, 1).'0000'; // Landesverband
		}

		$kette[] = '00000'; // DSB

		return array_values(array_unique($kette));
	}

	/**
	 * Baut die vier Menüpunkte des Wertungsportals (Spieler, Vereine,
	 * Verbände, Turniere) als fertige Listeneinträge.
	 *
	 * @return array Vier HTML-Zeilen; Einträge ohne eingestellte Seite
	 *               zeigen auf einen leeren Verweis
	 */
	public static function Navigation()
	{
		return array
		(
			'<li class="first"><a href="'.self::getSpielerseite(false).'">Spieler</a></li>',
			'<li class=""><a href="'.self::getVereinseite(false).'">Vereine</a></li>',
			'<li class=""><a href="'.self::getVerbandseite(false).'">Verbände</a></li>',
			'<li class="last"><a href="'.self::getTurnierseite(false).'">Turniere</a></li>',
		);
	}

	/**
	 * Liefert die Gewinnerwartung aus zwei Wertungszahlen.
	 *
	 * Gerechnet wird seit 1.45.0 nach der Wertungsordnung (Normalverteilung,
	 * siehe Spielerwertung::gewinnerwartung()) statt mit der logistischen
	 * Elo-Formel; die wich bei großen Differenzen sichtbar von der Auswertung
	 * ab. Der Spielberichtsbogen braucht die Funktion nur noch als Ersatz,
	 * wenn die Schnittstelle zu einer Partie kein `expected` liefert.
	 *
	 * @param  int|string   $dwz       Eigene DWZ
	 * @param  int|string   $gegnerdwz DWZ des Gegners
	 * @return string|false            Erwartung mit drei Nachkommastellen und
	 *                                 Dezimalpunkt, false wenn eine der beiden
	 *                                 Zahlen fehlt
	 */
	public static function Gewinnerwartung($dwz, $gegnerdwz)
	{
		$erwartung = \Schachbulle\ContaoWertungsportalBundle\Helper\Spielerwertung::gewinnerwartung((int) $dwz, (int) $gegnerdwz);

		return $erwartung === null ? false : sprintf('%5.3f', $erwartung);
	}

	/**
	 * Funktion Resultat
	 * Wandelt "WHITE_WINS" u.ä. in "1:0" um
	 *
	 * @param  string $string Ergebniscode der Schnittstelle
	 * @return string         Ergebnis als Text; unbekannte Codes unverändert
	 */
	public static function Resultat($string)
	{
		switch($string)
		{
			case 'WHITE_WINS': $ergebnis = '1:0'; break;
			case 'PLUS_MINUS': $ergebnis = '+:-'; break;
			case 'REMIS': $ergebnis = '½:½'; break;
			case 'BLACK_WINS': $ergebnis = '0:1'; break;
			case 'MINUS_PLUS': $ergebnis = '-:+'; break;
			case 'MINUS_MINUS': $ergebnis = '-:-'; break;
			case 'ZERO_MINUS': $ergebnis = '0:-'; break;
			case 'ZERO_HALF': $ergebnis = '0:½'; break;
			case 'MINUS_ZERO': $ergebnis = '-:0'; break;
			case 'HALF_ZERO': $ergebnis = '½:0'; break;
			default: $ergebnis = $string; break;
		}
		return $ergebnis;
	}

	/**
	 * Liefert die Länge jedes Monats eines Jahres — im Schaltjahr mit 29
	 * Tagen im Februar.
	 *
	 * @param  int|string $jahr Jahreszahl, vierstellig
	 * @return array            Zwölf Werte, beginnend mit dem Januar
	 */
	public static function Monatstage($jahr)
	{
		$monate = array
		(
			1 => 31,
			2 => 28,
			3 => 31,
			4 => 30,
			5 => 31,
			6 => 30,
			7 => 31,
			8 => 31,
			9 => 30,
			10 => 31,
			11 => 30,
			12 => 31
		);

		if(($jahr % 400) == 0 || (($jahr % 4) == 0 && ($jahr % 100) != 0))
		{
			// Schaltjahr
			$monate[2] = 29;
			return $monate;
		}
		else
		{
			// Kein Schaltjahr
			return $monate;
		}
	}

	public static function datum_mysql2php($datum)
	{
		return $datum ? substr($datum, 8, 2) . '.' . substr($datum, 5, 2) . '.' . substr($datum, 0, 4) : '';
	}

	/**
	 * Füllt fehlende Felder eines Spieler-DTOs der Wertungsportal-API
	 * (players, whitePlayer, blackPlayer) mit Standardwerten auf, damit
	 * Zugriffe auf optionale Felder keine Fehler auslösen.
	 *
	 * @param       Array $player Spieler-DTO aus der API (kann unvollständig sein)
	 * @return      Array
	 */
	public static function PlayerDefaults($player)
	{
		if(!is_array($player)) $player = array();

		$defaults = array
		(
			'playerUuid'               => false,
			'nuLigaPersonId'           => false,
			'firstname'                => false,
			'lastname'                 => false,
			'birthyear'                => false,
			'vkz'                      => false,
			'memberNo'                 => false,
			'clubName'                 => false,
			'fideId'                   => false,
			'playerNo'                 => false,
			'eloPlayer'                => false,
			'ratingOld'                => false,
			'indexOld'                 => false,
			'ratingNew'                => false,
			'indexNew'                 => false,
			'factorK'                  => false,
			'averageRatingCompetitors' => false,
			'wins'                     => false,
			'numberOfGames'            => false,
			'winsExpected'             => false,
			'tournamentPerformance'    => false,
		);

		return array_merge($defaults, $player);
	}

	/**
	 * Formatiert ein Datum aus der Wertungsportal-API fehlertolerant um.
	 * Fehlt der Wert oder passt er nicht zum Eingabeformat (z. B. wenn ein
	 * Turnier noch nie berechnet wurde und lastCalculated fehlt), wird der
	 * Standardwert zurückgegeben statt einen Fehler auszulösen.
	 *
	 * Nachkommastellen der Sekunden werden übergangen: nu liefert
	 * lastCalculated inzwischen auch als „2026-11-12T08:44:09.363". Das Format
	 * 'Y-m-d\TH:i:s' paßte darauf nicht, und „Letzte Berechnung am" stand bei
	 * solchen Turnieren auf „unbekannt" (gemessen 12.11.2026).
	 *
	 * @param       String $wert      Datumswert aus der API (kann fehlen/leer sein)
	 * @param       String $informat  Eingabeformat, z. B. 'Y-m-d' oder 'Y-m-d\TH:i:s'
	 * @param       String $outformat Ausgabeformat, z. B. 'd.m.Y' oder 'd.m.Y H:i'
	 * @param       String $default   Rückgabe, wenn kein gültiges Datum vorliegt
	 * @return      String
	 */
	public static function ApiDatum($wert, $informat = 'Y-m-d', $outformat = 'd.m.Y', $default = 'unbekannt')
	{
		if(!$wert || !is_string($wert)) return $default;

		$datum = \DateTime::createFromFormat($informat, preg_replace('/(\d{2}:\d{2}:\d{2})\.\d+$/', '$1', $wert));

		return $datum ? $datum->format($outformat) : $default;
	}

	/**
	 * Ersetzt Nullwerte in einem Zahlenarray durch den Mittelwert der
	 * benachbarten Werte.
	 *
	 * Gebraucht wird das für das DWZ-Diagramm der Karteikarte: Turniere ohne
	 * gemeldete Leistung hinterlassen dort sonst Löcher in der Kurve.
	 *
	 * @param  array $array Zahlenwerte in ihrer zeitlichen Reihenfolge
	 * @return array         Dieselben Werte, Nullen durch Schätzungen ersetzt
	 */
	public static function Mittelwerte($array)
	{

		$value = 0;
		$key = -1;
		for($x = 0; $x < count($array); $x++)
		{
			if($array[$x] > 0)
			{
				// Wert ungleich 0 gefunden, das ist der Nachfolgerwert
				// Anzahl 0-Werte davor ermitteln
				$teiler = $x - $key;
				if($teiler > 1)
				{
					// Nullwerte gefunden, ersetzen durch Mittelwerte
					// Mittelwertedifferenz ermitteln
					$mittelwert_differenz = sprintf('%d', ($value - $array[$x]) / $teiler);
					if($key == -1)
					{
						// Nullwerte am Anfang mit aktuellem Wert befüllen
						for($y = 0; $y < $x; $y++)
						{
							$array[$y] = $array[$x];
						}
					}
					else
					{
						// Nullwerte in der Arraymitte mit Differenz füllen
						for($y = $key + 1; $y < $x; $y++)
						{
							$array[$y] = $array[$y-1] - $mittelwert_differenz;
						}
					}
				}
				// Neue Vorgängerwerte setzen, aktuellen Wert benutzen
				$key = $x;
				$value = $array[$x];
			}
		}

		// Nullwerte am Arrayende auffüllen
		for($y = $key + 1; $y < count($array); $y++)
		{
			$array[$y] = $value;
		}

		return $array;

	}

	/**
	 * Setzt den Spielernamen zusammen mit einem Link zur Karteikarte
	 * @param       Array      $person
	 * @return      String
	 */
	public static function Spielername($person)
	{
		// Akademischer Titel hinten an (ab 1.59.0): „Müller, Hans, Dr."
		$name = self::mitTitel(sprintf('%s, %s', $person['lastname'], $person['firstname']), self::titel($person['nuLigaPersonId'] ?? ''), ', ');

		if($person['nuLigaPersonId']) $return = sprintf('<a href="'.self::getSpielerseiteUrl().'/%s'.\Schachbulle\ContaoWertungsportalBundle\Helper\Helper::urlSuffix().'">%s</a>', $person['nuLigaPersonId'], $name);
		else $return = $name;

		return $return;
	}

	/**
	 * Titel je NU-Nummer, einmal je Seitenaufruf geladen; null = noch nicht.
	 *
	 * @var array<string,string>|null
	 */
	protected static $titelListe = null;

	/**
	 * Liefert den akademischen Titel eines Spielers („Dr.", „Prof. Dr." …).
	 *
	 * Der Titel kommt aus dem monatlichen Spieler-Import der
	 * Mitgliederverwaltung (Spalte „Titel" → tl_wertungsportal_persons.titel),
	 * nicht von nu. Beim ersten Aufruf werden alle Titel auf einmal geladen —
	 * im Export vom 02.11.2026 waren es 2.694 Personen —, damit eine Liste mit
	 * hunderten Spielern keine Abfrage je Zeile auslöst.
	 *
	 * @param mixed $nuId NU-Nummer (nuLigaPersonId), leer für Teilnehmer ohne Person
	 *
	 * @return string Titel, '' wenn keiner hinterlegt ist oder die Datenbank
	 *                nicht erreichbar war
	 */
	public static function titel($nuId)
	{
		$nuId = (string) $nuId;
		if($nuId === '') return '';

		if(self::$titelListe === null)
		{
			self::$titelListe = array();

			try
			{
				$objTitel = \Contao\Database::getInstance()->execute("SELECT nuLigaPersonId, titel FROM tl_wertungsportal_persons WHERE titel != '' AND nuLigaPersonId != ''");

				while($objTitel->next())
				{
					self::$titelListe[(string) $objTitel->nuLigaPersonId] = trim((string) $objTitel->titel);
				}
			}
			catch(\Throwable $e)
			{
				// Ohne Titel weiterarbeiten — ein Name ist auch ohne „Dr." richtig
			}
		}

		return self::$titelListe[$nuId] ?? '';
	}

	/**
	 * Hängt den Titel an einen Namen in der Form „Nachname, Vorname".
	 *
	 * Schreibweise nach Vorgabe von Frank Binding (18.11.2026): Der Titel
	 * steht hinten, wie in den DWZ-Listen des DSB („Müller,Hans,Dr."). Das
	 * Trennzeichen richtet sich nach der Stelle — die Listen schreiben
	 * „Müller, Hans", die Karteikarte „Müller,Hans".
	 *
	 * @param string $name     Name ohne Titel
	 * @param string $titel    Titel, '' für keinen
	 * @param string $trenner  Zeichen zwischen Name und Titel, z. B. ', ' oder ','
	 *
	 * @return string Name mit Titel, ohne Titel unverändert
	 */
	public static function mitTitel($name, $titel, $trenner = ', ')
	{
		$titel = trim((string) $titel);

		return $titel === '' ? (string) $name : $name.$trenner.$titel;
	}

	/**
	 * Korrigiert die Anzeige der Punkte: aus „6.0" wird „6", aus „6.5" „6½".
	 *
	 * Die Multiplikation mit 1 schneidet die überflüssige Null ab. In PHP 7 war
	 * sie auch bei einem leeren oder nicht numerischen Wert harmlos (Warnung,
	 * Ergebnis 0); seit PHP 8 wirft sie dort einen TypeError und brächte damit
	 * die ganze Turnierausgabe zu Fall. Die Schnittstelle liefert bei nicht
	 * ausgewerteten Turnieren durchaus leere Punktfelder — deshalb der Riegel
	 * davor.
	 *
	 * @param  mixed $points Punktzahl, üblicherweise als Zeichenkette
	 * @return string        Anzeigefertige Punktzahl; ein nicht numerischer
	 *                       Wert kommt unverändert zurück
	 */
	public static function Punkte($points)
	{
		if($points === null || $points === '') return '';
		if(!is_numeric($points)) return (string) $points;

		return ($points == 0.5) ? '½' : str_replace('.5', '½', (string) ($points * 1));
	}

	/**
	 * Korrigiert die Anzeige der Gesamtpunkte
	 * 6 -> 6,0
	 * 12.3 -> 12,3
	 * 1.5 -> 1,5 usw.
	 * @param       String      $points
	 * @return      String
	 */
	public static function Gesamtpunkte($points)
	{
		return str_replace('.', ',', sprintf('%.1f', $points));
	}

	/**
	 * Gibt den Erwartungswert in der Form x,xxx zurück.
	 *
	 * @param  float|false $we Erwartungswert, false wenn keiner vorliegt
	 * @return string          Zahl mit drei Nachkommastellen und Komma,
	 *                         leer bei false
	 */
	public static function Erwartungswert($we)
	{
		if($we === false) return '';
		else return str_replace('.', ',', sprintf('%.3f', $we));
	}

	/**
	 * Gibt DWZ und Wertungsindex in der Anzeigeform „1834 -42" zurück.
	 *
	 * Die geschützten Leerzeichen halten die Spalten in der Tabelle bündig;
	 * ein normales Leerzeichen würde beim Umbruch verlorengehen.
	 *
	 * @param  int|string $rating      Wertungszahl
	 * @param  int|string $ratingIndex Wertungsindex
	 * @return string                  Leer, wenn beide Werte 0 sind
	 */
	public static function DWZ($rating, $ratingIndex)
	{
		return ($rating == 0 && $ratingIndex == 0) ? '' : sprintf("%s -%s", str_replace(' ', '&nbsp;&nbsp;', sprintf("%4d", $rating)), str_replace(' ', '&nbsp;&nbsp;', sprintf("%3d", $ratingIndex)));
	}

	/**
	 * Kürzt den Turniernamen auf 60 Zeichen und hängt „ [...]" an.
	 *
	 * Früher lief die Kürzung über einen Umweg: Der Name wurde nach
	 * ISO-8859-1 gewandelt, byteweise abgeschnitten und wieder nach UTF-8
	 * zurückgewandelt — nur damit `substr()` nicht mitten in einem Umlaut
	 * schneidet. Die dafür benutzten Funktionen `utf8_decode()`/`utf8_encode()`
	 * sind seit PHP 8.2 abgekündigt und fallen in PHP 9 weg. `mb_substr()`
	 * schneidet von sich aus nach ZEICHEN und braucht den Umweg nicht; für
	 * Namen mit Zeichen außerhalb von Latin-1 (etwa polnische oder tschechische
	 * Turniernamen) ist das Ergebnis obendrein richtig statt zerstört.
	 *
	 * @param  string $value Turniername
	 * @return string        Höchstens 60 Zeichen, bei Kürzung mit „ [...]"
	 */
	public static function Turnierkurzname($value)
	{
		$value = (string) $value;

		return (mb_strlen($value) > 60) ? mb_substr($value, 0, 60).' [...]' : $value;
	}

	/**
	 * Liefert zu einem Spieler dessen Mitgliedsstatus.
	 *
	 * @param  array        $person Spielerdaten mit `memberships`
	 * @param  string|false $vkz    Gewünschte Vereinskennziffer; ohne Angabe
	 *                              zählt die erste Mitgliedschaft
	 * @return string               'P' bei passiver Mitgliedschaft, sonst leer
	 */
	public static function getMitgliedsstatus($person, $vkz = false)
	{
		$status = '';
		foreach($person['memberships'] as $mitgliedschaft)
		{
			if($vkz == $mitgliedschaft['vkz'] || !$vkz)
			{
				$status = $mitgliedschaft['licenceState'] == 'PASSIVE' ? 'P' : '';
				break;
			}
		}
		return $status;
	}

	/**
	 * Liefert zu einem Spieler dessen Mitgliedsnummer im Verein.
	 *
	 * @param  array        $person Spielerdaten mit `memberships`
	 * @param  string|false $vkz    Gewünschte Vereinskennziffer; ohne Angabe
	 *                              zählt die erste Mitgliedschaft
	 * @return string               Mitgliedsnummer, leer wenn keine vorliegt
	 */
	public static function getMitgliedsnummer($person, $vkz = false)
	{
		$nummer = '';
		foreach($person['memberships'] as $mitgliedschaft)
		{
			if($vkz == $mitgliedschaft['vkz'] || !$vkz)
			{
				$nummer = sprintf('%04d', $mitgliedschaft['memberNo']);
				break;
			}
		}
		return $nummer;
	}

	/**
	 * Gibt die Kalenderwoche aus Spielerdatensatz zurück
	 * @param       Array      $person
	 * @return      String
	 */
	public static function Kalenderwoche($person)
	{
		if(isset($person['weekOfLastTournamentEvaluation']))
		{
			$return = sprintf('<span title="Woche/Jahr der letzten Auswertung">%s/%s</span>', substr($person['weekOfLastTournamentEvaluation'], -2), substr($person['weekOfLastTournamentEvaluation'], 0, 4));
		}
		else $return = '';
		return $return;
	}

	/**
	 * Zieht aus einem Array von Arrays eine einzelne Spalte heraus.
	 *
	 * Beispiel: `array(array('item'=>1,'val'=>2), array('item'=>3,'val'=>6))`
	 * ergibt mit $extract = 'val' das Array `array(2, 6)`.
	 *
	 * @param  array  $array   Array von Arrays
	 * @param  string $extract Name des gesuchten Schlüssels
	 * @return array           Die Werte dieses Schlüssels in ihrer Reihenfolge
	 */
	public static function ArrayExtract($array, $extract)
	{
		//echo "<pre>";
		//echo count($array);
		//echo "</pre>";
		$newArr = array();
		foreach($array as $key => $value)
		{
			$newArr[] = $value[$extract];
		}
		return $newArr;
	}


	/**
	 * Baut den Hinweis, dass eine Ausgabe aus dem Zwischenspeicher stammt.
	 * Ohne Argument gilt der ganze Seitenaufruf (API::cacheStatus liefert den
	 * frühesten Ablaufzeitpunkt aller Cache-Treffer); mit einer API-Antwort
	 * als Argument gilt nur diese eine Abfrage.
	 *
	 * Steht die Schnittstelle nicht zur Verfügung (abgeschaltet oder ohne
	 * Antwort) und wurden deshalb abgelaufene Daten ausgeliefert, hat dieser
	 * Fall Vorrang: Dann nennt der Hinweis den Grund und das Alter der Daten,
	 * nicht einen Erneuerungszeitpunkt — der wäre in dieser Lage eine leere
	 * Zusage.
	 *
	 * @param  array|null $result  optionale API-Antwort
	 * @return string              Hinweistext oder '' (frisch von der Schnittstelle)
	 */
	public static function cacheHinweis($result = null)
	{
		$format = !empty($GLOBALS['TL_CONFIG']['datimFormat']) ? $GLOBALS['TL_CONFIG']['datimFormat'] : 'd.m.Y H:i';

		// Notbetrieb zuerst prüfen. Beide Rückfallebenen können auf derselben
		// Seite vorkommen (eine Abfrage aus dem Zwischenspeicher, eine aus der
		// örtlichen Datenbank) — dann werden sie in einem Satz genannt
		if(is_array($result))
		{
			$notstand = array_key_exists('notstand', $result) ? $result['notstand'] : false;
			$lokalstand = !empty($result['lokalquelle']) ? (int) ($result['lokalstand'] ?? 0) : false;
		}
		else
		{
			$notstand = \Schachbulle\ContaoWertungsportalBundle\Helper\API::notstand();
			$lokalstand = \Schachbulle\ContaoWertungsportalBundle\Helper\Lokal::stand();
		}

		if($notstand !== false || $lokalstand !== false)
		{
			$quellen = array();

			if($notstand !== false)
			{
				$quellen[] = ($notstand > 0)
					? 'zwischengespeicherte Daten vom '.\Contao\Date::parse($format, (int) $notstand).' Uhr'
					: 'zwischengespeicherte Daten';
			}

			if($lokalstand !== false)
			{
				$quellen[] = ($lokalstand > 0)
					? 'Daten aus dem örtlichen Datenbestand (letzte Aktualisierung am '.\Contao\Date::parse($format, (int) $lokalstand).' Uhr)'
					: 'Daten aus dem örtlichen Datenbestand';
			}

			return \Schachbulle\ContaoWertungsportalBundle\Helper\API::MELDUNG_KEINE_LIVEDATEN.' Angezeigt werden '.implode(' und ', $quellen).'.';
		}

		if(is_array($result))
		{
			// cachestand/cacheablauf setzt API::autoQuery in BEIDEN Fällen —
			// beim Lesen aus dem Zwischenspeicher wie beim frischen Abruf
			$ablauf = isset($result['cacheablauf']) ? (int) $result['cacheablauf'] : 0;
			$stand = isset($result['cachestand']) ? (int) $result['cachestand'] : 0;
		}
		else
		{
			$status = \Schachbulle\ContaoWertungsportalBundle\Helper\API::cacheStatus();
			$stand = \Schachbulle\ContaoWertungsportalBundle\Helper\API::cacheStand();

			// Kam nichts aus dem Zwischenspeicher, sind die Daten frisch von
			// der Schnittstelle — auch dafür gehört ein Stand hin
			if($status === false)
			{
				$status = \Schachbulle\ContaoWertungsportalBundle\Helper\API::frischStatus();
				$stand = \Schachbulle\ContaoWertungsportalBundle\Helper\API::frischStand();
			}

			// Weder das eine noch das andere: Auf dieser Seite wurde gar keine
			// Abfrage gestellt (oder keine, die abgelegt werden durfte)
			if($status === false) return '';

			$ablauf = (int) $status;
			$stand = (int) $stand;
		}

		$teile = array();

		// Der Stand ist die wichtigere Angabe: Bei einer Cachezeit von einer
		// Woche sagt der Erneuerungszeitpunkt wenig darüber, wie alt das ist,
		// was gerade auf dem Bildschirm steht
		if($stand > 0) $teile[] = '<b>Stand: '.\Contao\Date::parse($format, $stand).'</b>';
		if($ablauf > 0) $teile[] = '(Nächstes Update: '.\Contao\Date::parse($format, $ablauf).')';

		return implode(' ', $teile);
	}

	/**
	 * Baut die Fehlermeldung, die ein Modul über seinen Fehler-Slot ausgibt.
	 * Steht die Schnittstelle nicht zur Verfügung, ist das kein Fehler der
	 * Schnittstelle, sondern ein Betriebszustand — dann erscheint die schlichte
	 * Meldung ohne HTTP-Code und ohne technische Begleittexte.
	 *
	 * @param  array $result  Antwort von API::autoQuery
	 * @return string         Fehlertext für die Ausgabe
	 */
	public static function apiFehler($result)
	{
		if(!empty($result['keine_livedaten'])) return \Schachbulle\ContaoWertungsportalBundle\Helper\API::MELDUNG_KEINE_LIVEDATEN;

		// Gebremster Besucher: Das ist kein Fehler der Schnittstelle, sondern
		// eine Entscheidung dieser Website — entsprechend ohne HTTP-Code und
		// ohne technischen Beitext
		if(!empty($result['gebremst'])) return \Schachbulle\ContaoWertungsportalBundle\Helper\Besucherbremse::MELDUNG;

		// Fehlermeldung der API ermitteln (body ist im Fehlerfall meist ein String)
		$meldung = '';
		if(isset($result['body']) && is_string($result['body']) && $result['body'] != '') $meldung = $result['body'];
		elseif(!empty($result['error_message'])) $meldung = $result['error_message'];

		return 'Die Wertungsportal-API meldet einen Fehler (HTTP-Code '.($result['http_code'] ?? '?').')'.($meldung ? ': '.$meldung : '');
	}

	/**
	 * Entfernt Platzhalter-Mitgliedschaften mit der Nummer 0 aus einer
	 * kompletten API-Antwort — unabhängig davon, in welcher Form sie die
	 * Mitgliedschaften mitliefert:
	 *   body.data[].memberships     (Spieler-, Vereins-, Verbandsliste)
	 *   body.memberships            (Karteikarte)
	 *   body.person.memberships     (Turnierhistorie)
	 *
	 * nu vergibt beim Anlegen einer Person zunächst die Mitgliedsnummer 0000
	 * und liefert diesen Eintrag auch dann noch mit, wenn die endgültige
	 * Nummer längst feststeht. Ohne diesen Filter erscheint der Spieler in
	 * jeder Ausgabe doppelt beim selben Verein bzw. mit der Nummer 0000.
	 *
	 * Der Filter läuft zentral in API::autoQuery() und wirkt damit auf ALLE
	 * Ausgaben — auch bei Cache-Treffern, also ohne Warten auf den Cachelauf.
	 *
	 * @param  array $result   API-Antwort
	 * @return array           Antwort mit bereinigten Mitgliedschaften
	 */
	public static function filterMitgliedsnummern($result)
	{
		if(!is_array($result) || !isset($result['body']) || !is_array($result['body'])) return $result;

		$filter = function($memberships)
		{
			return is_array($memberships) ? \Schachbulle\ContaoWertungsportalBundle\Models\WertungsportalPersonsMembershipsModel::filtereNullnummern($memberships) : $memberships;
		};

		// Listen (data-Array)
		if(isset($result['body']['data']) && is_array($result['body']['data']))
		{
			foreach($result['body']['data'] as $i => $person)
			{
				if(isset($person['memberships'])) $result['body']['data'][$i]['memberships'] = $filter($person['memberships']);
			}
		}

		// Einzelne Person (Karteikarte)
		if(isset($result['body']['memberships'])) $result['body']['memberships'] = $filter($result['body']['memberships']);

		// Turnierhistorie (person-Knoten)
		if(isset($result['body']['person']['memberships'])) $result['body']['person']['memberships'] = $filter($result['body']['person']['memberships']);

		return $result;
	}

	/**
	 * Konvertiert einen Namen für die Wertungsportal-API:
	 * Jeder durch Leerzeichen getrennte Namensteil wird einzeln geslugt
	 * (Umlaute u.ä.), die Leerzeichen bleiben erhalten — "von Dissen" darf
	 * nicht als "von-dissen" an die API gehen, sonst gibt es keine Treffer
	 * @param $name        Namensbestandteil (Nachname oder Vorname)
	 * @return string      Konvertierter Name
	 */
	public static function slugName($name)
	{
		$name = trim((string) $name);
		if($name === '') return '';

		$slug = \Contao\System::getContainer()->get('contao.slug');
		$teile = array();

		foreach(preg_split('/\s+/', $name) as $teil)
		{
			$teil = $slug->generate($teil, 1);
			if($teil !== '') $teile[] = $teil;
		}

		return implode(' ', $teile);
	}

	/**
	 * Erzeugt den Suchalias eines Textes: kleingeschrieben, ohne Umlaute und
	 * Sonderzeichen, Wörter durch Bindestrich getrennt ("Büchenbach Open" →
	 * "buechenbach-open"). Grundlage ist der Slug-Generator mit deutschem
	 * Sprachraum — nur der schreibt Umlaute so um, wie sie auch von Hand
	 * geschrieben werden (ü → ue, ß → ss). Genau das löst das Suchproblem:
	 * "Büchenbach" und "Buechenbach" ergeben denselben Alias, ebenso
	 * "Königsspringer"/"Koenigsspringer" oder "Groß-Gerau"/"Gross-Gerau".
	 *
	 * Verwendet wird der reine Slug-Generator (contao.slug.generator), NICHT
	 * der Contao-Dienst contao.slug: Letzterer stellt rein numerischen Werten
	 * ein "id-" voran (aus "2025" würde "id-2025", das fände sich dann nicht
	 * mehr in "open-2025") und zieht ohne ausdrückliche Optionen die
	 * Einstellungen einer Seite heran. Sollte der Dienst einmal nicht
	 * öffentlich sein, greift der Umweg über contao.slug samt Rücknahme des
	 * Präfixes.
	 *
	 * Ein Text ohne verwertbare Zeichen (z. B. der nu-Turniername "-") ergäbe
	 * einen leeren Alias und wäre damit von "noch nicht erzeugt" nicht zu
	 * unterscheiden. Solche Werte bekommen deshalb den Platzhalter "-", den
	 * der Slug-Generator selbst nie liefert (er schneidet Trennzeichen an den
	 * Rändern ab).
	 *
	 * @param $text        Ausgangstext (Vereins-, Turnier- oder Personenname)
	 * @return string      Alias, '' bei leerer Eingabe, '-' ohne verwertbare Zeichen
	 */
	public static function alias($text)
	{
		$text = trim((string) $text);
		if($text === '') return '';

		$optionen = array('validChars' => 'a-z0-9', 'locale' => 'de', 'delimiter' => '-');
		$container = \Contao\System::getContainer();

		if($container->has('contao.slug.generator'))
		{
			$alias = $container->get('contao.slug.generator')->generate($text, $optionen);
		}
		else
		{
			$alias = $container->get('contao.slug')->generate($text, $optionen);
			// "id-"-Präfix des Contao-Dienstes zurücknehmen (siehe oben)
			if(preg_match('/^id-[1-9][0-9]*$/', $alias)) $alias = substr($alias, 3);
		}

		return $alias !== '' ? $alias : '-';
	}

	/**
	 * Behält in einer Trefferliste der Funktion Spielerliste nur die Spieler,
	 * deren Vorname mit der Eingabe beginnt.
	 *
	 * nu vergleicht den Vornamen nur vollständig („Li, Nat" findet dort
	 * keinen „Nathan", Vorgang SPS-33996). Ab KURZER_NACHNAME Zeichen gleicht
	 * die örtliche Suche das aus; bei kürzeren Nachnamen wie „Li" oder „Ma"
	 * fragt Spieler.php deshalb nur mit dem Nachnamen an und filtert hier.
	 * Verglichen wird über Helper::alias(), also ohne Rücksicht auf Groß-
	 * und Kleinschreibung und Umlautschreibweise („Jörg" passt zu „jo" und
	 * zu „joe").
	 *
	 * @param mixed  $resultArr Antwort von API::autoQuery() mit body.data;
	 *                          alles andere (Fehler, Notbetrieb ohne Liste)
	 *                          kommt unverändert zurück
	 * @param string $vorname   Eingegebener Vornamensanfang, Rohstring; leer
	 *                          = nicht filtern
	 *
	 * @return mixed Die Antwort, in body.data nur noch passende Spieler
	 *               (neu durchnumeriert); totalCount in den Metadaten wird
	 *               angepaßt, falls vorhanden
	 */
	public static function filterVornamenAnfang($resultArr, $vorname)
	{
		$anfang = self::alias($vorname);

		// Ohne verwertbare Zeichen ("-") gäbe es nichts zu vergleichen
		if($anfang === '' || $anfang === '-' || !isset($resultArr['body']['data']) || !is_array($resultArr['body']['data'])) return $resultArr;

		$resultArr['body']['data'] = array_values(array_filter($resultArr['body']['data'], function($person) use ($anfang)
		{
			return strpos(self::alias($person['firstname'] ?? ''), $anfang) === 0;
		}));

		if(isset($resultArr['body']['metadata']['totalCount'])) $resultArr['body']['metadata']['totalCount'] = count($resultArr['body']['data']);

		return $resultArr;
	}

	/**
	 * Lokale Spielersuche in tl_wertungsportal_persons als Namensanfang-Suche.
	 * Wird als Fallback genutzt, wenn die Wertungsportal-API keine Treffer
	 * liefert (die API vergleicht nur komplette Felder — "müll" findet dort
	 * kein "müller"). Die Rückgabe hat das Format einer API-Antwort der
	 * Funktion Spielerliste, damit die Helper-Klasse Spielersuche sie
	 * unverändert aufbereiten kann.
	 *
	 * PERFORMANCE (gemessen am Livesystem 27.07.2026): Die erste Fassung
	 * suchte mit führendem Platzhalter (LIKE '%x%') und prüfte die laufende
	 * Mitgliedschaft per EXISTS-Unterabfrage in derselben WHERE-Klausel.
	 * Beides ist nicht indexierbar — die Abfrage lief als vollständiger
	 * Tabellendurchlauf über alle Personen und wertete je Zeile die
	 * Unterabfrage aus: 5,4 Sekunden je erfolgloser Suche.
	 * Jetzt: Suche am Namensanfang (nutzt den Index auf den Aliasfeldern)
	 * und Mitgliedschaftsprüfung nachgelagert nur für die Kandidaten.
	 *
	 * UMLAUTE: Gesucht wird über die Aliasfelder (lastnameAlias/
	 * firstnameAlias) statt über die Klarnamen — Suchbegriff und gespeicherter
	 * Name laufen beide durch Helper::alias(). Damit findet "müller" auch ein
	 * als "Mueller" gemeldetes Konto und umgekehrt. Voraussetzung ist die
	 * Migration, die den Bestand mit Aliasen versieht.
	 *
	 * @param $nachname    Nachname (Namensanfang, Rohstring ohne Slug)
	 * @param $vorname     Vorname (Namensanfang, optional)
	 * @param $limit       Maximale Trefferzahl
	 * @return array|false API-förmiges Ergebnis oder false ohne Treffer
	 */
	public static function lokaleSpielersuche($nachname, $vorname = '', $limit = 300)
	{
		$nachname = trim((string) $nachname);
		$vorname = trim((string) $vorname);

		// Ein Nachname von mindestens drei Zeichen ist Pflicht: Kürzere
		// Eingaben liefern zehntausende Zeilen, und eine Suche nur über den
		// Vornamen könnte den Namensindex nicht nutzen (Tabellendurchlauf).
		// Der Vorname verfeinert lediglich das Ergebnis
		if(mb_strlen($nachname) < self::KURZER_NACHNAME) return false;

		// Suchbegriffe in Aliase umwandeln (Umlaute, Groß-/Kleinschreibung).
		// "-" bedeutet: keine verwertbaren Zeichen — damit ist nicht zu suchen
		$nachnameAlias = self::alias($nachname);
		$vornameAlias = self::alias($vorname);

		if($nachnameAlias === '' || $nachnameAlias === '-') return false;
		if($vornameAlias === '-') $vornameAlias = '';

		// Suchbedingungen aufbauen (LIKE-Platzhalter im Suchbegriff entschärfen).
		// Verstorbene und Blacklist-Personen bleiben wie in der Bestenliste außen vor
		$bedingungen = array
		(
			"p.published = '1'",
			"p.verstorben != '1'",
			"p.blocked != '1'",
		);
		$werte = array();

		$bedingungen[] = 'p.lastnameAlias LIKE ?';
		$werte[] = addcslashes($nachnameAlias, '%_\\').'%';

		if($vornameAlias !== '')
		{
			$bedingungen[] = 'p.firstnameAlias LIKE ?';
			$werte[] = addcslashes($vornameAlias, '%_\\').'%';
		}

		// Mehr Kandidaten laden als am Ende angezeigt werden, weil gleich noch
		// die Abgemeldeten herausfallen. Nur die benötigten Spalten holen —
		// die Personentabelle führt rund 40 Felder (Adresse, Datenschutz,
		// Import-Zusatzdaten), die für die Trefferliste keine Rolle spielen
		// Sortiert wird nach den Aliasfeldern, damit der zusammengesetzte Index
		// (published, lastnameAlias, firstnameAlias) auch die Sortierung
		// abdeckt und MySQL das Ergebnis nicht nachträglich sortieren muss
		$objPersonen = \Contao\Database::getInstance()->prepare("SELECT p.id, p.nuLigaPersonId, p.firstname, p.lastname, p.rating, p.`index`, p.fideId, p.weekOfLastTournamentEvaluation FROM tl_wertungsportal_persons p WHERE ".implode(' AND ', $bedingungen)." ORDER BY p.lastnameAlias, p.firstnameAlias LIMIT ".((int) $limit * 2))
		                                       ->execute(...$werte);

		if(!$objPersonen->numRows) return false;

		// Personen einsammeln (DTO im Format der API-Personendatensätze)
		$personen = array();
		while($objPersonen->next())
		{
			$row = $objPersonen->row();
			$dto = array
			(
				'nuLigaPersonId' => $row['nuLigaPersonId'],
				'firstname'      => $row['firstname'],
				'lastname'       => $row['lastname'],
				'rating'         => $row['rating'] ? (int) $row['rating'] : false,
				'index'          => $row['index'] ? (int) $row['index'] : false,
				'memberships'    => array(),
			);
			if($row['fideId']) $dto['fideId'] = $row['fideId'];
			if((string) $row['weekOfLastTournamentEvaluation'] !== '') $dto['weekOfLastTournamentEvaluation'] = $row['weekOfLastTournamentEvaluation'];
			$personen[$row['id']] = $dto;
		}

		// Laufende Mitgliedschaften der Kandidaten in einem Rutsch laden
		// (ACTIVE zuerst, die Spielersuche-Aufbereitung bricht beim ersten
		// Aktiv-Status ab). Der Filter läuft hier statt als Unterabfrage in
		// der Personensuche: Er greift nur auf die wenigen Kandidaten statt
		// auf jede Zeile der Personentabelle. Beendete Mitgliedschaften
		// bleiben außen vor, damit bei einem Vereinswechsel nicht der alte
		// Verein erscheint; das Datum liegt als TT.MM.JJJJ vor und wird wie
		// in der Mitgliedschafts-Sortierung nach JJJJMMTT umgestellt
		$laufend = "(m.spielgenehmigungBis = '' OR CONCAT(SUBSTRING(m.spielgenehmigungBis, 7, 4), SUBSTRING(m.spielgenehmigungBis, 4, 2), SUBSTRING(m.spielgenehmigungBis, 1, 2)) >= ?)";

		$objMitgliedschaften = \Contao\Database::getInstance()->prepare("SELECT m.pid, m.vkz, m.clubName, m.licenceState FROM tl_wertungsportal_persons_memberships m WHERE m.pid IN (".implode(',', array_map('intval', array_keys($personen))).") AND m.published = 1 AND ".$laufend." ORDER BY m.licenceState")
		                                               ->execute(date('Ymd'));
		while($objMitgliedschaften->next())
		{
			if(!isset($personen[$objMitgliedschaften->pid])) continue;
			$personen[$objMitgliedschaften->pid]['memberships'][] = array
			(
				'vkz'          => $objMitgliedschaften->vkz,
				'clubName'     => $objMitgliedschaften->clubName,
				'licenceState' => $objMitgliedschaften->licenceState,
			);
		}

		// Abgemeldete Spieler (keine laufende Mitgliedschaft) entfernen und
		// auf die gewünschte Trefferzahl kürzen
		$gefiltert = array();
		foreach($personen as $person)
		{
			if(empty($person['memberships'])) continue;
			$gefiltert[] = $person;
			if(count($gefiltert) >= $limit) break;
		}

		if(!count($gefiltert)) return false;

		// API-förmige Antwort bauen und FIDE-Daten (Elo/Titel) anreichern
		$result = array
		(
			'error'     => false,
			'http_code' => 200,
			'body'      => array('data' => $gefiltert),
		);

		return self::setFIDEDaten($result, array('funktion' => 'Spielerliste'));
	}

	/**
	 * Lokale Turniersuche in tl_wertungsportal_tournaments über das Aliasfeld.
	 * Wird als Fallback genutzt, wenn die Wertungsportal-API keine Treffer
	 * liefert. Sie hilft in zwei Fällen:
	 *
	 * 1. UMLAUTE — eine Suche nach "büchenbach" findet an der Schnittstelle
	 *    nichts, wenn das Turnier dort als "Buechenbach" hinterlegt ist.
	 *    Hier laufen Suchbegriff und gespeicherte Bezeichnung beide durch
	 *    Helper::alias(), die Schreibweise spielt also keine Rolle mehr.
	 * 2. TEILWORTE — die label-Abfrage von nu vergleicht nur den Anfang der
	 *    Bezeichnung; lokal wird an beliebiger Stelle gesucht.
	 *
	 * WICHTIG: Die lokale Turniertabelle ist ein Spiegel dessen, was über
	 * frühere Abfragen schon einmal durchgelaufen ist — sie ist NICHT
	 * vollständig. Die Trefferliste kann deshalb weniger Turniere enthalten,
	 * als die Schnittstelle kennen würde. Deswegen läuft die lokale Suche
	 * ausschließlich als Fallback und weist die Anzeige darauf hin.
	 *
	 * @param $suche       Suchbegriff (Rohstring)
	 * @param $von         Beginn des Zeitraums (JJJJ-MM-TT), optional
	 * @param $bis         Ende des Zeitraums (JJJJ-MM-TT), optional
	 * @param $zps         VKZ-Präfix des Verbands, optional
	 * @param $limit       Maximale Trefferzahl
	 * @return array|false API-förmiges Ergebnis oder false ohne Treffer
	 */
	public static function lokaleTurniersuche($suche, $von = '', $bis = '', $zps = '', $limit = 500)
	{
		$alias = self::alias($suche);

		// Ohne verwertbaren Suchbegriff hat die lokale Suche keinen Sinn:
		// Sie würde den ganzen Spiegelbestand ausgeben und damit vortäuschen,
		// es handle sich um ein vollständiges Suchergebnis
		if($alias === '' || $alias === '-') return false;

		$bedingungen = array("t.published = '1'", 't.labelAlias LIKE ?');
		$werte = array('%'.addcslashes($alias, '%_\\').'%');

		// Zeitraum wie an der Schnittstelle über das Turnierende eingrenzen.
		// enddate steht als JJJJ-MM-TT in der Tabelle und ist damit direkt
		// vergleichbar; leere Werte bleiben außen vor
		if($von !== '')
		{
			$bedingungen[] = "t.enddate != '' AND t.enddate >= ?";
			$werte[] = $von;
		}
		if($bis !== '')
		{
			$bedingungen[] = "t.enddate != '' AND t.enddate <= ?";
			$werte[] = $bis;
		}

		// Verbandsfilter: nu sucht über das Präfix der VKZ, hier genauso
		$zps = rtrim((string) $zps, '0');
		if($zps !== '')
		{
			$bedingungen[] = 't.vkz LIKE ?';
			$werte[] = addcslashes($zps, '%_\\').'%';
		}

		$objTurniere = \Contao\Database::getInstance()->prepare("SELECT t.uuid, t.label, t.vkz, t.enddate, t.playerCount, t.referentFirstname, t.referentLastname FROM tl_wertungsportal_tournaments t WHERE ".implode(' AND ', $bedingungen)." ORDER BY t.enddate DESC LIMIT ".(int) $limit)
		                                       ->execute(...$werte);

		if(!$objTurniere->numRows) return false;

		// Antwort im Format der API-Funktion Turnierliste aufbauen, damit die
		// Helper-Klasse Turniersuche sie unverändert aufbereiten kann
		$daten = array();
		while($objTurniere->next())
		{
			$daten[] = array
			(
				'uuid'              => $objTurniere->uuid,
				'label'             => $objTurniere->label,
				'vkz'               => $objTurniere->vkz,
				'enddate'           => $objTurniere->enddate,
				'playerCount'       => $objTurniere->playerCount,
				'referentFirstname' => $objTurniere->referentFirstname,
				'referentLastname'  => $objTurniere->referentLastname,
			);
		}

		return array
		(
			'error'     => false,
			'http_code' => 200,
			'body'      => array('data' => $daten),
		);
	}

	/**
	 * Überprüft den Suchbegriff für eine Spielersuche
	 * @param $search      Suchbegriff
	 * @return array       Array mit Typ und Vorname+Nachname und Vorname+Nachname gedreht
	 */
	public static function checkSearchstringPlayer($search)
	{
		// Rückgabefelder vorbelegen, damit auch pkz/zps sowie der Komma-Zweig
		// keine undefinierten Variablen zurückgeben
		$vorname = $vorname2 = $nachname = $nachname2 = '';

		if(is_numeric($search)) $typ = 'pkz'; // Eine PKZ wurde übergeben
		elseif(strlen($search) == 10 && substr($search,5,1) == '-') $typ = 'zps'; // Eine ZPS wurde übergeben
		else
		{
			// HTML-Entities entfernen (Fixt das Problem mit O'Donnell als Suchstring)
			$search = html_entity_decode($search, ENT_QUOTES | ENT_XML1, 'UTF-8');

			// Ein Name wurde übergeben, zuerst akademische Titel entfernen
			$search = str_replace(',Prof. Dr.','',$search);
			$search = str_replace(',Prof.Dr.','',$search);
			$search = str_replace(',Prof.','',$search);
			$search = str_replace(',Dr.','',$search);
			$search = str_replace('Prof. Dr. ','',$search);
			$search = str_replace('Prof.Dr. ','',$search);
			$search = str_replace('Prof. ','',$search);
			$search = str_replace('Dr. ','',$search);

			// Name am Komma trennen
			$typ = 'name';
			$strKomma = explode(',', $search);
			if(isset($strKomma[1]))
			{
				// Suchbegriff entspricht Nachname, Vorname
				$nachname = trim($strKomma[0]);
				$vorname = trim($strKomma[1]);
			}
			else
			{
				$nachname = $search;
				$vorname = '';
				// Auf Leerzeichen als Trennzeichen überprüfen
				$strLeer = explode(' ', $search);
				if(isset($strLeer[1]))
				{
					// Suchbegriff entspricht Vorname Nachname (wahrscheinlich)
					$nachname2 = trim($strLeer[1]);
					$vorname2 = trim($strLeer[0]);
				}
				else
				{
					// Suchbegriff entspricht Nachname (wahrscheinlich)
					$nachname2 = trim($search);
					$vorname2 = '';
				}
			}
		}

		return array
		(
			'typ'       => $typ,
			'vorname'   => $vorname,
			'vorname2'  => $vorname2,
			'nachname'  => $nachname,
			'nachname2' => $nachname2,
		);
	}

	/**
	 * Funktion Laendercode
	 * @param     string $ioc      dreistelliger IOC-Code
	 * @return    string           CSS-Klassen für Verwendung CSS-Datei des Bundles components/flag-icon-css
	 */
	public static function Laendercode($ioc)
	{
		$ioc = trim(strtoupper($ioc));
		if(!$ioc) return '';

		foreach(self::$countries as $country)
		{
			if($country['ioc'] == $ioc)
			{
				return 'flag-icon flag-icon-'.strtolower($country['alpha2']);
			}
		}
		return '';
	}

}