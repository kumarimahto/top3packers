<?php
defined('BASEPATH') OR exit('No direct script access allowed');
$route['default_controller'] = 'login';
$route['404_override'] = '';

$route['search'] = 'home/search';
$route["photo-gallery"]="gallery/photo_gallery";
$route["video-gallery"]="gallery/video_gallery";
$route["(:any).htm"]="home/error";
$route["infrastructure"]="about/infrastructure";
$route["why-choose-us"]="about/choose";
// About page — show primary About index (not the 'choose' snippet)
$route["about"] = "about";

// Accept common contact slugs and map to Contacts controller
$route["contact"] = "contacts";
$route["home-relocation"]="services/homeRelocation";
$route["office-relocation"]="services/office";
$route["car-transportation"]="services/car";
$route["bike-transportation"]="services/bikeTransportation";
$route["packing-moving-service"]="services/packing";
$route["warehouse"]="services/warehouse";
$route["packing-moving"]="services/packing";
$route["loading-unloading-service"]="services/loading";
$route["commercial-shifting-service"]="services/commercialShifting";


$route["contacts"]="contacts"; 
$route["blogs"]="blogs";


$route["services"]="services";


// Our Branches main page 
$route['our-branches'] = 'packers_movers/PackersMovers/index';

// State page (list of cities)
$route['our-branches/(:any)'] = 'packers_movers/PackersMovers/state_services/$1';

// City page
$route['our-branches/(:any)/(:any)'] = 'packers_movers/PackersMovers/city/$1/$2';
// SEO-friendly packers-movers URLs (state and city)
$route['packers-movers-(:any)-india'] = 'packers_movers/PackersMovers/state_services/$1';
$route['(:any)-packers-movers-(:any)'] = 'packers_movers/PackersMovers/city/$2/$1';
$route['packers-movers-(:any)'] = 'packers_movers/PackersMovers/state_services/$1';

// Root packers-movers listing (show states)


// Packers & Movers dynamic routes


$route['(:any)'] = 'autopage/route/$1';

$route['translate_uri_dashes'] = TRUE; 

$route['privacy-policy'] = 'home/privacy_policy';
$route['terms-condition'] = 'home/terms_conditions';
