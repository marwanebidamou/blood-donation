<?php

use Illuminate\Database\Seeder;

class VillesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //
        // Fetching json data form file
        $json_file='[
			{
				"_value": "casablanca",
				"libelle": "casablanca"
			},
			{
				"_value": "rabat",
				"libelle": "rabat"
			},
			{
				"_value": "marrakech",
				"libelle": "marrakech"
			},
			{
				"_value": "fes",
				"libelle": "fès"
			},
			{
				"_value": "tanger",
				"libelle": "tanger"
			},
			{
				"_value": "agadir",
				"libelle": "agadir"
			},
			{
				"_value": "kenitra",
				"libelle": "kénitra"
			},
			{
				"_value": "sale",
				"libelle": "salé"
			},
			{
				"_value": "meknes",
				"libelle": "meknès"
			},
			{
				"_value": "oujda",
				"libelle": "oujda"
			},
			{
				"_value": "el-jadida",
				"libelle": "el jadida"
			},
			{
				"_value": "mohammedia",
				"libelle": "mohammédia"
			},
			{
				"_value": "temara",
				"libelle": "témara"
			},
			{
				"_value": "tetouan",
				"libelle": "tétouan"
			},
			{
				"_value": "beni-mellal",
				"libelle": "beni mellal"
			},
			{
				"_value": "nador",
				"libelle": "nador"
			},
			{
				"_value": "khouribga",
				"libelle": "khouribga"
			},
			{
				"_value": "safi",
				"libelle": "safi"
			},
			{
				"_value": "settat",
				"libelle": "settat"
			},
			{
				"_value": "berkane",
				"libelle": "berkane"
			},
			{
				"_value": "taza",
				"libelle": "taza"
			},
			{
				"_value": "inezgan",
				"libelle": "inezgane"
			},
			{
				"_value": "berrechid",
				"libelle": "berrechid"
			},
			{
				"_value": "khemisset",
				"libelle": "khemisset"
			},
			{
				"_value": "larache",
				"libelle": "larache"
			},
			{
				"_value": "laayoune",
				"libelle": "laayoune"
			},
			{
				"_value": "khenifra",
				"libelle": "khenifra"
			},
			{
				"_value": "sidi-kacem",
				"libelle": "sidi kacem"
			},
			{
				"_value": "ait-melloul",
				"libelle": "ait melloul"
			},
			{
				"_value": "fquih-ben-salah",
				"libelle": "fquih ben salah"
			},
			{
				"_value": "sidi-slimane",
				"libelle": "sidi slimane"
			},
			{
				"_value": "tiznit",
				"libelle": "tiznit"
			},
			{
				"_value": "al-hoceima",
				"libelle": "al hoceima"
			},
			{
				"_value": "sefrou",
				"libelle": "sefrou"
			},
			{
				"_value": "kelaat-sraghna",
				"libelle": "kelaat sraghna"
			},
			{
				"_value": "taroudant",
				"libelle": "taroudant"
			},
			{
				"_value": "ksar-el-kebir",
				"libelle": "ksar el kebir"
			},
			{
				"_value": "oulad-teima",
				"libelle": "oulad teima"
			},
			{
				"_value": "taounate",
				"libelle": "taounate"
			},
			{
				"_value": "essaouira",
				"libelle": "essaouira"
			},
			{
				"_value": "taourirt",
				"libelle": "taourirt"
			},
			{
				"_value": "rommani",
				"libelle": "rommani"
			},
			{
				"_value": "sidi-bennour",
				"libelle": "sidi bennour"
			},
			{
				"_value": "guelmim",
				"libelle": "guelmim"
			},
			{
				"_value": "ben-guerir",
				"libelle": "ben guerir"
			},
			{
				"_value": "benslimane",
				"libelle": "benslimane"
			},
			{
				"_value": "tiflet",
				"libelle": "tiflet"
			},
			{
				"_value": "youssoufia",
				"libelle": "youssoufia"
			},
			{
				"_value": "oued-zem",
				"libelle": "oued zem"
			},
			{
				"_value": "dcheira",
				"libelle": "dcheira"
			},
			{
				"_value": "ouarzazate",
				"libelle": "ouarzazate"
			},
			{
				"_value": "souk-el-arbaa",
				"libelle": "souk el arbaa du gharb"
			},
			{
				"_value": "guercif",
				"libelle": "guercif"
			},
			{
				"_value": "mechra-bel-ksiri",
				"libelle": "mechra bel ksiri"
			},
			{
				"_value": "chefchaouen",
				"libelle": "chefchaouen"
			},
			{
				"_value": "errachidia",
				"libelle": "errachidia"
			},
			{
				"_value": "fnideq",
				"libelle": "fnideq"
			},
			{
				"_value": "azrou",
				"libelle": "azrou"
			},
			{
				"_value": "ouazzane",
				"libelle": "ouazzane"
			},
			{
				"_value": "azemmour",
				"libelle": "azemmour"
			},
			{
				"_value": "al-aaroui",
				"libelle": "al aaroui"
			},
			{
				"_value": "bouznika",
				"libelle": "bouznika"
			},
			{
				"_value": "skhirat",
				"libelle": "skhirat"
			},
			{
				"_value": "tinghir",
				"libelle": "tinghir"
			},
			{
				"_value": "martil",
				"libelle": "martil"
			},
			{
				"_value": "mdiq",
				"libelle": "mdiq"
			},
			{
				"_value": "midelt",
				"libelle": "midelt"
			},
			{
				"_value": "sidi-yahya-du-gharb",
				"libelle": "sidi yahya du gharb"
			},
			{
				"_value": "zemamra",
				"libelle": "zemamra"
			},
			{
				"_value": "assilah",
				"libelle": "assilah"
			},
			{
				"_value": "biougra",
				"libelle": "biougra"
			},
			{
				"_value": "dakhla",
				"libelle": "dakhla"
			},
			{
				"_value": "jerada",
				"libelle": "jerada"
			},
			{
				"_value": "kasba-tadla",
				"libelle": "kasba tadla"
			},
			{
				"_value": "mrirt",
				"libelle": "m\'rirt"
			},
			{
				"_value": "zaio",
				"libelle": "zaïo"
			},
			{
				"_value": "ben-ahmed",
				"libelle": "ben ahmed"
			},
			{
				"_value": "el-hajeb",
				"libelle": "el hajeb"
			},
			{
				"_value": "imzouren",
				"libelle": "imzouren"
			},
			{
				"_value": "targuist",
				"libelle": "targuist"
			},
			{
				"_value": "sebt-gzoula",
				"libelle": "sebt gzoula"
			},
			{
				"_value": "zagora",
				"libelle": "zagora"
			},
			{
				"_value": "ahfir",
				"libelle": "ahfir"
			},
			{
				"_value": "azilal",
				"libelle": "azilal"
			},
			{
				"_value": "bensergao",
				"libelle": "bensergao"
			},
			{
				"_value": "bouarfa",
				"libelle": "bouarfa"
			},
			{
				"_value": "boulemane",
				"libelle": "boulemane"
			},
			{
				"_value": "er-rissani",
				"libelle": "er rissani"
			},
			{
				"_value": "had-soualem",
				"libelle": "had soualem"
			},
			{
				"_value": "kalaat-mgouna",
				"libelle": "kalaat mgouna"
			},
			{
				"_value": "lbir-jdid",
				"libelle": "lbir jdid"
			},
			{
				"_value": "segangane",
				"libelle": "segangane"
			},
			{
				"_value": "ain-taoujdate",
				"libelle": "ain taoujdate"
			},
			{
				"_value": "ait-baha",
				"libelle": "ait baha"
			},
			{
				"_value": "ait-ourir",
				"libelle": "ait ourir"
			},
			{
				"_value": "anza",
				"libelle": "anza"
			},
			{
				"_value": "ifrane",
				"libelle": "ifrane"
			},
			{
				"_value": "bab-berred",
				"libelle": "bab berred"
			},
			{
				"_value": "ben-taieb",
				"libelle": "ben taieb"
			},
			{
				"_value": "ain-harrouda",
				"libelle": "ain harrouda"
			},
			{
				"_value": "echemmaia",
				"libelle": "echemmaia"
			},
			{
				"_value": "imintanoute",
				"libelle": "imintanoute"
			},
			{
				"_value": "midar",
				"libelle": "midar"
			},
			{
				"_value": "sidi-allal-el-bahraoui",
				"libelle": "sidi allal el bahraoui"
			},
			{
				"_value": "tan-tan",
				"libelle": "tan tan"
			},
			{
				"_value": "tikiouine",
				"libelle": "tikiouine"
			},
			{
				"_value": "sebt-ouled-nemma",
				"libelle": "sebt ouled nemma"
			},
			{
				"_value": "afourar",
				"libelle": "afourar"
			},
			{
				"_value": "ain-el-aouda",
				"libelle": "ain el aouda"
			},
			{
				"_value": "ain-bni-mathar",
				"libelle": "ain bni mathar"
			},
			{
				"_value": "ain-leuh",
				"libelle": "ain leuh"
			},
			{
				"_value": "aklim",
				"libelle": "aklim"
			},
			{
				"_value": "al-haouz",
				"libelle": "al haouz"
			},
			{
				"_value": "arfoud",
				"libelle": "arfoud"
			},
			{
				"_value": "attaouia",
				"libelle": "attaouia"
			},
			{
				"_value": "sidi-bouknadel",
				"libelle": "sidi bouknadel"
			},
			{
				"_value": "demnate",
				"libelle": "demnate"
			},
			{
				"_value": "el-aioun",
				"libelle": "el aioun"
			},
			{
				"_value": "er-rich",
				"libelle": "er rich"
			},
			{
				"_value": "goulmima",
				"libelle": "goulmima"
			},
			{
				"_value": "had-kourt",
				"libelle": "had kourt"
			},
			{
				"_value": "jamaat-shaim",
				"libelle": "jamâat shaim"
			},
			{
				"_value": "maaziz",
				"libelle": "maaziz"
			},
			{
				"_value": "ras-el-ain",
				"libelle": "ras el ain"
			},
			{
				"_value": "sidi-allal-tazi",
				"libelle": "sidi allal tazi"
			},
			{
				"_value": "sidi-rahal",
				"libelle": "sidi rahal"
			},
			{
				"_value": "agourai",
				"libelle": "agourai"
			},
			{
				"_value": "ait-amira",
				"libelle": "ait amira"
			},
			{
				"_value": "aoulouz",
				"libelle": "aoulouz"
			},
			{
				"_value": "arekmane",
				"libelle": "arekmane"
			},
			{
				"_value": "bejaad",
				"libelle": "bejaad"
			},
			{
				"_value": "belfaa",
				"libelle": "belfaa"
			},
			{
				"_value": "beni-bouifrour",
				"libelle": "beni bouifrour"
			},
			{
				"_value": "bouizakarne",
				"libelle": "bouizakarne"
			},
			{
				"_value": "chichaoua",
				"libelle": "chichaoua"
			},
			{
				"_value": "dcheira-el-jihadia",
				"libelle": "dcheira el jihadia"
			},
			{
				"_value": "deroua",
				"libelle": "deroua"
			},
			{
				"_value": "driouch",
				"libelle": "driouch"
			},
			{
				"_value": "el-gara",
				"libelle": "el gara"
			},
			{
				"_value": "farkhana",
				"libelle": "farkhana"
			},
			{
				"_value": "issaguen",
				"libelle": "issaguen"
			},
			{
				"_value": "karia-ba-mohamed",
				"libelle": "karia ba mohamed"
			},
			{
				"_value": "laaounate",
				"libelle": "laaounate"
			},
			{
				"_value": "lamjaara",
				"libelle": "lamjaara"
			},
			{
				"_value": "oualidia",
				"libelle": "oualidia"
			},
			{
				"_value": "massa",
				"libelle": "massa"
			},
			{
				"_value": "moulay-bousselham",
				"libelle": "moulay bousselham"
			},
			{
				"_value": "my-idriss-zerhoune",
				"libelle": "my idriss zerhoune"
			},
			{
				"_value": "ouled-ayad",
				"libelle": "ouled ayad"
			},
			{
				"_value": "ouled-frej",
				"libelle": "ouled frej"
			},
			{
				"_value": "ouled-teima",
				"libelle": "ouled teima"
			},
			{
				"_value": "selouane",
				"libelle": "selouane"
			},
			{
				"_value": "sidi-ifni",
				"libelle": "sidi ifni"
			},
			{
				"_value": "sidi-smail",
				"libelle": "sidi smail"
			},
			{
				"_value": "souk-sebt",
				"libelle": "souk sebt"
			},
			{
				"_value": "taliouine",
				"libelle": "taliouine"
			},
			{
				"_value": "tamallalt",
				"libelle": "tamallalt"
			},
			{
				"_value": "taznakht",
				"libelle": "taznakht"
			},
			{
				"_value": "temsamane",
				"libelle": "temsamane"
			},
			{
				"_value": "tendrara",
				"libelle": "tendrara"
			},
			{
				"_value": "beni-enzar",
				"libelle": "beni enzar"
			},
			{
				"_value": "tit-mellil",
				"libelle": "tit mellil"
			},
			{
				"_value": "bnidrar",
				"libelle": "bnidrar"
			},
			{
				"_value": "ain-atik",
				"libelle": "ain atik"
			},
			{
				"_value": "aghbala",
				"libelle": "aghbala"
			},
			{
				"_value": "ain-attiq",
				"libelle": "ain attiq"
			},
			{
				"_value": "ain-erragada",
				"libelle": "ain erragada"
			},
			{
				"_value": "ain-zohra",
				"libelle": "ain zohra"
			},
			{
				"_value": "ait-yadine",
				"libelle": "ait yadine"
			},
			{
				"_value": "amzmiz",
				"libelle": "amzmiz"
			},
			{
				"_value": "anezi",
				"libelle": "anezi"
			},
			{
				"_value": "anzi",
				"libelle": "anzi"
			},
			{
				"_value": "asjen",
				"libelle": "asjen"
			},
			{
				"_value": "taza",
				"libelle": "bab taza"
			},
			{
				"_value": "beni-ansar",
				"libelle": "beni ansar"
			},
			{
				"_value": "beni-drar",
				"libelle": "beni drar"
			},
			{
				"_value": "bni-chiker",
				"libelle": "bni chiker"
			},
			{
				"_value": "bni-rzine",
				"libelle": "bni rzine"
			},
			{
				"_value": "bni-ykhlef",
				"libelle": "bni ykhlef"
			},
			{
				"_value": "boufakrane",
				"libelle": "boufakrane"
			},
			{
				"_value": "bouguedra",
				"libelle": "bouguedra"
			},
			{
				"_value": "boujdour",
				"libelle": "boujdour"
			},
			{
				"_value": "boumalne-dades",
				"libelle": "boumalne dades"
			},
			{
				"_value": "dar-el-kebdani",
				"libelle": "dar el kebdani"
			},
			{
				"_value": "drargua",
				"libelle": "drargua"
			},
			{
				"_value": "el-aioun-sidi-mellouk",
				"libelle": "el aioun sidi mellouk"
			},
			{
				"_value": "el-ghiate",
				"libelle": "el ghiate"
			},
			{
				"_value": "el-guerdane",
				"libelle": "el guerdane"
			},
			{
				"_value": "el-hanchane",
				"libelle": "el hanchane"
			},
			{
				"_value": "el-kbab",
				"libelle": "el kbab"
			},
			{
				"_value": "el-ksiba",
				"libelle": "el ksiba"
			},
			{
				"_value": "el-ouatia",
				"libelle": "el ouatia"
			},
			{
				"_value": "es-semara",
				"libelle": "es semara"
			},
			{
				"_value": "zhiliga",
				"libelle": "ezzhiliga"
			},
			{
				"_value": "fdalate",
				"libelle": "fdalate"
			},
			{
				"_value": "figuig",
				"libelle": "figuig"
			},
			{
				"_value": "foum-jemaa",
				"libelle": "foum jemaa"
			},
			{
				"_value": "guisser",
				"libelle": "guisser"
			},
			{
				"_value": "hattane",
				"libelle": "hattane"
			},
			{
				"_value": "imouzzer-kender",
				"libelle": "imouzzer kender"
			},
			{
				"_value": "jemaa-shaim",
				"libelle": "jemaa shaim"
			},
			{
				"_value": "jorf-el-melha",
				"libelle": "jorf el melha"
			},
			{
				"_value": "ketama",
				"libelle": "ketama"
			},
			{
				"_value": "khnichet",
				"libelle": "khnichet"
			},
			{
				"_value": "laatamna",
				"libelle": "laatamna"
			},
			{
				"_value": "lakhsas",
				"libelle": "lakhsas"
			},
			{
				"_value": "laouamra",
				"libelle": "laouamra"
			},
			{
				"_value": "loudaya",
				"libelle": "loudaya"
			},
			{
				"_value": "lqliaa",
				"libelle": "lqliaa"
			},
			{
				"_value": "mhaya",
				"libelle": "mhaya"
			},
			{
				"_value": "missour",
				"libelle": "missour"
			},
			{
				"_value": "ouaouizeght",
				"libelle": "ouaouizeght"
			},
			{
				"_value": "oued-laou",
				"libelle": "oued laou"
			},
			{
				"_value": "oulad-abbou",
				"libelle": "oulad abbou"
			},
			{
				"_value": "oulad-berhil",
				"libelle": "oulad berhil"
			},
			{
				"_value": "oulad-said",
				"libelle": "oulad said"
			},
			{
				"_value": "oulad-zbair",
				"libelle": "oulad zbair"
			},
			{
				"_value": "ouled-berhil",
				"libelle": "ouled berhil"
			},
			{
				"_value": "ouled-boughadi",
				"libelle": "ouled boughadi"
			},
			{
				"_value": "ouled-hcine",
				"libelle": "ouled hcine"
			},
			{
				"_value": "ouled-yaich",
				"libelle": "ouled yaich"
			},
			{
				"_value": "oulmes",
				"libelle": "oulmes"
			},
			{
				"_value": "outat-el-haj",
				"libelle": "outat el haj"
			},
			{
				"_value": "saidia",
				"libelle": "saidia"
			},
			{
				"_value": "selfat",
				"libelle": "selfat"
			},
			{
				"_value": "sid-lmokhtar",
				"libelle": "sidi lmokhtar"
			},
			{
				"_value": "sidi-bibi",
				"libelle": "sidi bibi"
			},
			{
				"_value": "sidi-bou-othmane",
				"libelle": "sidi bou othmane"
			},
			{
				"_value": "sidi-el-aidi",
				"libelle": "sidi el aidi"
			},
			{
				"_value": "sidi-el-yamani",
				"libelle": "sidi el yamani"
			},
			{
				"_value": "sidi-hajjaj",
				"libelle": "sidi hajjaj"
			},
			{
				"_value": "sidi-jaber",
				"libelle": "sidi jaber"
			},
			{
				"_value": "sidi-mohammed-ben-rahal",
				"libelle": "sidi mohammed ben rahal"
			},
			{
				"_value": "sidi-ouassay",
				"libelle": "sidi ouassay"
			},
			{
				"_value": "skhour-rhamna",
				"libelle": "skhour rhamna"
			},
			{
				"_value": "souk-tlet-el-gharb",
				"libelle": "souk tlet el gharb"
			},
			{
				"_value": "tamanar",
				"libelle": "tamanar"
			},
			{
				"_value": "tamsia",
				"libelle": "tamsia"
			},
			{
				"_value": "tata",
				"libelle": "tata"
			},
			{
				"_value": "tineghir",
				"libelle": "tineghir"
			},
			{
				"_value": "tissa",
				"libelle": "tissa"
			},
			{
				"_value": "tnine-oudaya",
				"libelle": "tnine oudaya"
			},
			{
				"_value": "zoumi",
				"libelle": "zoumi"
			},
			{
				"_value": "bouskoura",
				"libelle": "bouskoura"
			},
			{
				"_value": "lakhssas",
				"libelle": "lakhssas"
			},
			{
				"_value": "boujad",
				"libelle": "boujad"
			},
			{
				"_value": "tazarine",
				"libelle": "tazarine"
			},
			{
				"_value": "driouch",
				"libelle": "dar kabdani driouach"
			},
			{
				"_value": "khouribgua",
				"libelle": "khouribgua"
			},
			{
				"_value": "nouasseur",
				"libelle": "nouasseur"
			},
			{
				"_value": "tamesna",
				"libelle": "tamesna"
			},
			{
				"_value": "tadla",
				"libelle": "tadla"
			}
		]';
    $jsonData = json_decode($json_file, true);

    // Creating array and inserting records
    foreach($jsonData as $value){
        $tableArray = [
            'libelle' =>$value['libelle']
        ]; 
        //creating the record in database 
        $icd = \DB::table('villes')->insert($tableArray ); 
 } 
    }
}
