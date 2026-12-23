<?php

namespace App\Http\Controllers;

use App\Support\CmsContentRepository;
use Illuminate\View\View;

/**
 * Dedicated profile page for GECO Africa's founder and Managing Director,
 * Eng. Jean Kizito MUNYARUGERERO (/jean-kizito).
 *
 * Every value below is the page's default content. The CMS (page key "founder")
 * stores an editable copy, and published edits replace these defaults at render time.
 * Sources: his 2025 CV and the GECO Africa company profile. Only the founder is
 * presented here; other staff are deliberately left out.
 */
class FounderController extends Controller
{
    public function index(): View
    {
        return view('founder', [
            'pageTitle' => 'Eng. Jean Kizito Munyarugerero | Founder, GECO Africa',
            'pageDescription' => 'Meet Eng. Jean Kizito Munyarugerero, geotechnical, materials and pavement engineer and founder of GECO Africa Ltd, the first Rwandan consulting firm to open a private soil mechanics and geotechnical engineering laboratory.',
            'canonicalUrl' => 'https://gecoafrica.com/jean-kizito',
            'ogImage' => 'https://gecoafrica.com/images/team/jean-kizito.png',
            'ogImageAlt' => 'Portrait of Eng. Jean Kizito Munyarugerero, founder and Managing Director of GECO Africa Ltd',
            'preloadImage' => 'https://gecoafrica.com/images/team/jean-kizito.png',

            // Introduction (hero)
            'introEyebrow' => 'Founder & Managing Director · GECO Africa Ltd',
            'introFirstName' => 'Jean Kizito',
            'introSurname' => 'Munyarugerero',
            'introTitlePrefix' => 'Eng.',
            'introRole' => 'Geotechnical, Materials & Pavement Engineer',
            'introLede' => 'Two decades below the surface of Rwanda’s infrastructure. Eng. Jean Kizito founded GECO Africa, the first Rwandan consulting firm to open a private equipped soil mechanics and geotechnical engineering laboratory, and has shaped the foundations of airports, towers, bridges, dams and hundreds of kilometres of roads.',
            // TODO(client): supply a higher-resolution portrait (current file is 309×356 px).
            'introPortrait' => 'images/team/jean-kizito.png',
            'introPortraitAlt' => 'Portrait of Eng. Jean Kizito Munyarugerero, founder and Managing Director of GECO Africa Ltd',
            'introCredentials' => [
                'Registered Professional Engineer · IER',
                'Member, RSB/TC55 Roads & Highways Standards',
                'BSc (Eng) Civil Engineering · KIST',
            ],
            'introPrimaryLinkLabel' => 'Discuss a project',
            'introPrimaryLinkUrl' => '/contact',
            'introSecondaryLinkLabel' => 'Explore his career',

            // Key figures
            'statsItems' => [
                ['value' => '20+', 'label' => 'Years of geotechnical, materials and pavement engineering'],
                ['value' => '200+', 'label' => 'Geotechnical investigations led through GECO Africa'],
                ['value' => '2007', 'label' => 'GECO Africa formed; first Rwandan consulting firm with a private geotechnical lab'],
                ['value' => '6', 'label' => 'Years running the Soil Mechanics Laboratory at KIST'],
            ],

            // Story
            'storyEyebrow' => 'The engineer behind GECO Africa',
            'storyHeading' => 'From the university laboratory',
            'storyAccentHeading' => 'to the country’s first private one.',
            'storyParagraphs' => [
                'Jean Kizito earned his BSc (Eng) in Civil Engineering and Environmental Technology from the Kigali Institute of Science and Technology (KIST) in 2004. For six years he ran KIST’s Soil Mechanics and Geotechnical Engineering Laboratory and taught practical courses in engineering geology, soil mechanics and foundation engineering.',
                'Working alongside leading national and international firms, he took part in the geotechnical studies of landmark Rwandan projects, among them Bugesera International Airport, Kigali City Tower, the RAMA Building, the Eastern Province administrative building and the Kigali and Gisenyi marine bases.',
                'GECO Africa Ltd was first formed in 2007 and operated in his name. In 2009 it was registered as GECO Africa Ltd in response to the Government of Rwanda’s call to Rwandans to build consulting firms capable of meeting the country’s infrastructure challenges and competing with international companies. GECO Africa became the first Rwandan consulting firm to open a private equipped soil mechanics and geotechnical engineering laboratory, and it remains 100% Rwandan owned.',
                'Today he leads GECO Africa as Managing Director while serving as geotechnical, materials and pavement engineer on major road, bridge, water and building projects across the country: one of the rare practical geotechnical engineers in Rwanda.',
            ],
            'storyQuote' => 'Designing and building for ever.',
            'storyQuoteSource' => 'GECO Africa’s motto',

            // Expertise
            'expertiseEyebrow' => 'Areas of expertise',
            'expertiseHeading' => 'What he brings',
            'expertiseAccentHeading' => 'to every project.',
            'expertiseIntro' => 'Field investigation, laboratory evidence and engineering judgement, from the first borehole to the final layer of asphalt.',
            'expertiseAreas' => [
                [
                    'title' => 'Geotechnical investigation & foundation design',
                    'text' => 'Core drilling, SPT testing, soil and rock sampling, geological description and clear foundation recommendations for buildings, bridges, dams, reservoirs and towers.',
                    'tags' => ['Core drilling', 'SPT', 'Foundations', 'Slope stability'],
                ],
                [
                    'title' => 'Pavement & materials engineering',
                    'text' => 'Existing pavement evaluation, Mechanistic-Empirical pavement design and upgrade strategies from earth roads to sealed and dual-carriageway roads.',
                    'tags' => ['M-E design', 'Asphalt', 'Borrow pits', 'Quarries'],
                ],
                [
                    'title' => 'Construction supervision & quality control',
                    'text' => 'Quality control of bitumen and asphalt mixtures, concrete, steel and road furniture, with geotechnical control of culverts, cuttings and marshland embankments.',
                    'tags' => ['Supervision', 'QA/QC', 'Box culverts', 'Drainage'],
                ],
                [
                    'title' => 'Structural evaluation & laboratory testing',
                    'text' => 'Structural audits of concrete elements, retaining-wall and vibration-impact assessments, and laboratory practice aligned with ISO/IEC 17025.',
                    'tags' => ['Structural audit', 'GEO5', 'ISO/IEC 17025', 'Lab testing'],
                ],
            ],

            // Career highlights
            'careerEyebrow' => 'Career highlights',
            'careerHeading' => 'Two decades',
            'careerAccentHeading' => 'in the field.',
            'careerIntro' => 'A selection from his professional record, from national landmarks to the roads of Rwanda’s secondary cities.',
            'careerItems' => [
                ['period' => '2023 – 2025', 'role' => 'Geotechnical, Materials & Pavement Engineer', 'project' => 'Construction of tarmac roads in Nyanza: Cercle Gatagara – HVP Gatagara, Girimpuhwe School, Nyanza Dairy – High Court and Kavumu – UNILAK', 'organisation' => 'JV EPOS Ltd & Strong Construction Ltd · Client: Nyanza District'],
                ['period' => '2023', 'role' => 'Materials & Pavement Engineer', 'project' => 'Supervision of the upgrading of the Base – Butaro – Kidaho road (63 km)', 'organisation' => 'SMEC International'],
                ['period' => '2020 – 2023', 'role' => 'Geotechnical, Materials & Pavement Engineer', 'project' => 'Supervision of roads and drainage in six secondary cities: Rubavu, Musanze, Rusizi, Muhanga, Nyagatare and Huye', 'organisation' => 'H.P. Gauff Ingenieure – JBG & Ng’andu Consulting · Client: LODA'],
                ['period' => '2016 – 2020', 'role' => 'Geotechnical, Materials & Pavement Engineer', 'project' => 'Supervision of asphalt roads in Rusizi, Ruhango and Nyanza (Maranatha – Gihisi – Girimpuhwe – Nyanza modern market)', 'organisation' => 'GECO Africa Ltd · Clients: Rusizi, Ruhango and Nyanza Districts'],
                ['period' => '2019', 'role' => 'Geotechnical Engineer', 'project' => 'Geotechnical investigations for the Nyabarongo and Nyabugogo bridges, and the Rwondo hydropower plant', 'organisation' => 'With China Road and Bridge Corporation and Ngali Energy'],
                ['period' => '2009 – today', 'role' => 'Founder & Managing Director', 'project' => 'Leads GECO Africa’s studies and supervision of road and building projects, its geotechnical laboratory and its aggregate production', 'organisation' => 'GECO Africa Ltd'],
                ['period' => '2005 – 2008', 'role' => 'Geotechnical Engineer', 'project' => 'Bugesera International Airport, Rusumo Falls, Kanyonyomba earth dam, Novotel apartments and the Kibuye and Gisenyi marine bases', 'organisation' => 'With Tetra Tech, SNC-Lavalin, CGC China and MINADEF'],
                ['period' => 'Until 2009', 'role' => 'Head of Laboratory & Tutorial Assistant', 'project' => 'Ran the Soil Mechanics and Geotechnical Engineering Laboratory for six years; taught engineering geology, soil mechanics and foundation engineering', 'organisation' => 'Kigali Institute of Science and Technology (KIST)'],
            ],

            // Landmark projects
            'landmarkEyebrow' => 'Landmark work',
            'landmarkHeading' => 'Beneath the places',
            'landmarkAccentHeading' => 'Rwanda knows.',
            'landmarkProjects' => [
                ['name' => 'Bugesera International Airport', 'category' => 'Aviation', 'detail' => 'Geotechnical study · MININFRA'],
                ['name' => 'Kigali City Tower', 'category' => 'High-rise', 'detail' => 'Geotechnical studies'],
                ['name' => 'Rusumo Falls', 'category' => 'Energy', 'detail' => 'Geotechnical & hydrological studies · SNC-Lavalin'],
                ['name' => 'Nyabarongo & Nyabugogo bridges', 'category' => 'Bridges', 'detail' => 'Foundation investigations · CRBC'],
                ['name' => 'Dar es Salaam – Isaka – Kigali railway', 'category' => 'Rail', 'detail' => 'Feasibility investigations · GIBB Africa'],
                ['name' => 'CHIC, MIC & ACACIA complexes', 'category' => 'Commercial', 'detail' => 'Investigations for 5 to 13-storey buildings'],
                ['name' => 'Huye Stadium', 'category' => 'Sport', 'detail' => 'Geotechnical investigations'],
                ['name' => 'Kigali Bulk Water Supply', 'category' => 'Water', 'detail' => 'Investigations & trial embankment · WASAC'],
            ],

            // Equipment
            'equipmentEyebrow' => 'Equipment & capability',
            'equipmentHeading' => 'Built to test',
            'equipmentAccentHeading' => 'what lies beneath.',
            'equipmentIntro' => 'The firm he built is equipped to take a project from site survey to laboratory result: an in-house soil mechanics laboratory, survey instruments, an aggregate crushing plant and, through a long-standing drilling partner, a heavy-duty multipurpose drill rig.',
            'equipmentOwned' => [
                [
                    'title' => 'Soil mechanics & geotechnical laboratory',
                    'text' => 'GECO Africa’s own laboratory for soil, aggregate, cement, sand and water testing.',
                    'specs' => ['Ovens & electronic balances', 'Sieves & hydrometer apparatus', 'Proctor & CBR moulds', 'Direct shear apparatus', 'Consolidation & triaxial apparatus', 'Permeability & in-situ density apparatus'],
                    'image' => 'images/founder/soil-laboratory.webp',
                    'imageAlt' => 'Soil sample being prepared for testing in the GECO Africa laboratory',
                ],
                [
                    'title' => 'Survey & mapping',
                    'text' => 'Instruments for topographic survey, setting out and GIS mapping.',
                    'specs' => ['Pentax total station', 'High-sensitivity GPS (1 m precision)', 'Automatic level', 'AutoCAD, Covadis & ArcView design software'],
                    'image' => 'images/founder/total-station-survey.webp',
                    'imageAlt' => 'Total station set up for a topographic survey',
                ],
                [
                    'title' => 'Aggregate crushing plant',
                    'text' => 'Granite aggregates for roads, buildings and bridges, produced in Nyarugenge District, 15 km from Kigali’s main roundabout.',
                    'specs' => ['4, 6, 8, 10, 12 and 16 mm', '20, 25 and 31.5 mm', 'Crushed sand'],
                    // TODO(client): no photo of the crushing plant yet; a numbered text panel shows until one is added.
                    'image' => '',
                    'imageAlt' => '',
                ],
                [
                    'title' => 'Field logistics',
                    'text' => 'Four-wheel-drive transport and sampling kit for remote and hard-to-reach sites.',
                    'specs' => ['Toyota Land Cruiser', 'UDS & bulk soil sampling equipment'],
                    'image' => 'images/founder/uds-soil-sampling.webp',
                    'imageAlt' => 'Undisturbed soil sample tubes in their case beside a sampling rod',
                ],
            ],
            'equipmentRigTitle' => 'Multipurpose Drill MD35',
            'equipmentRigProvider' => 'Operated with our drilling partner, Africa Drilling & Exploration Ltd',
            'equipmentRigText' => 'A heavy-duty hydraulic rig in a compact frame, on crawler tracks or truck-mounted, built for remote sites that are hard to reach. It drills from vertical to 45°.',
            'equipmentRigImage' => 'images/founder/crawler-drill-rig.webp',
            'equipmentRigImageAlt' => 'Crawler-mounted drill rig on a geotechnical investigation site in Kigali',
            'equipmentRigSpecs' => [
                ['label' => 'Diamond core · N-size', 'value' => '350 m'],
                ['label' => 'Diamond core · H-size', 'value' => '220 m'],
                ['label' => 'Diamond core · P-size', 'value' => '145 m'],
                ['label' => 'Reverse circulation', 'value' => '100 m'],
                ['label' => 'Rotary · down-hole hammer', 'value' => '150 m'],
                ['label' => 'Engine', 'value' => 'Cummins 102 HP turbo diesel'],
            ],
            'equipmentGallery' => [
                ['image' => 'images/founder/drill-rig-borehole.webp', 'alt' => 'Drill rig mast over a borehole on a construction site', 'caption' => 'Core drilling for a multi-storey building'],
                ['image' => 'images/founder/core-drilling-site.webp', 'alt' => 'Tractor-mounted drilling rig on an investigation site', 'caption' => 'Core drilling and UDS sampling, Kimihurura'],
                ['image' => 'images/founder/crawler-drill-rig.webp', 'alt' => 'Crawler drill rig among trees on a city site', 'caption' => 'Investigations for the ACACIA towers, Kigali'],
            ],

            // Partners & clients
            'partnerNetworkEyebrow' => 'Partners & clients',
            'partnerNetworkHeading' => 'Trusted by',
            'partnerNetworkAccentHeading' => 'those who build.',
            'partnerNetworkIntro' => 'Over his career he has worked with national institutions, district authorities and international engineering firms. GECO Africa is registered with the Rwanda Development Board and recognised by the Ministry of Infrastructure and the City of Kigali.',
            'partnerNetworkGroups' => [
                ['label' => 'International engineering firms', 'names' => ['Tetra Tech', 'SNC-Lavalin', 'GIBB Africa', 'SMEC International', 'H.P. Gauff Ingenieure', 'China Road and Bridge Corporation', 'CREC', 'FROJO Engineering', 'MER Telecom', 'Canopies International', 'M&E Associates', 'eMi']],
                ['label' => 'Public institutions', 'names' => ['MININFRA', 'MINAGRI', 'MINADEF', 'LODA', 'WASAC', 'REG', 'Rwanda Civil Aviation Authority', 'City of Kigali']],
                ['label' => 'Private clients', 'names' => ['ENGEN Rwanda', 'Hotel Novotel', 'Kigali Real Estates', 'CHIC Ltd', 'MIC Ltd', 'Equity Bank Rwanda', 'Splendid Hotel']],
            ],

            // Credentials
            'credentialsEyebrow' => 'Credentials',
            'credentialsHeading' => 'Qualified,',
            'credentialsAccentHeading' => 'registered and current.',
            'credentialsItems' => [
                ['title' => 'BSc (Eng) Civil Engineering & Environmental Technology', 'detail' => 'Kigali Institute of Science and Technology (KIST)', 'year' => '2004'],
                ['title' => 'Registered Professional Engineer', 'detail' => 'Institution of Engineers Rwanda (IER) · No. A 346/EC/IER/2015', 'year' => '2015'],
                ['title' => 'Member, National Technical Committee RSB/TC55', 'detail' => 'Roads and Highways Engineering Standards · Rwanda Standards Board', 'year' => '2017 – today'],
                ['title' => 'Laboratory competence training', 'detail' => 'RS ISO/IEC 17025 and RS ISO 19011, at ULK and the Rwanda Standards Board', 'year' => 'ISO/IEC'],
            ],
            'credentialsLanguages' => [
                ['language' => 'Kinyarwanda', 'level' => 'Native'],
                ['language' => 'English', 'level' => 'Professional'],
                ['language' => 'French', 'level' => 'Professional'],
            ],

            // Closing call to action
            'ctaEyebrow' => 'Work with Eng. Jean Kizito',
            'ctaHeading' => 'Building on difficult ground?',
            'ctaAccentHeading' => 'Start with the facts beneath it.',
            'ctaText' => 'Talk to GECO Africa about geotechnical investigation, pavement design, laboratory testing or supervision. A full CV is available on request.',
            'ctaLinkLabel' => 'Contact GECO Africa',
            'ctaLinkUrl' => '/contact',

            'partners' => CmsContentRepository::partners(),
        ]);
    }
}
