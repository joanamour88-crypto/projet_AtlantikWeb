<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Home::index');

////////////////////// UC 1 ///////////////////////////
$routes->get('Accueil', 'Visiteur::Accueil');

////////////////////// UC 2 ///////////////////////////
$routes->match(['get','post'],'creeuncompte', 'Visiteur::CréationCompte');

////////////////////// UC 3 ///////////////////////////
$routes->get('voirliaison', 'Visiteur::voirLiaison');

////////////////////// UC 4 ///////////////////////////
$routes->get('voirtarif/(:num)', 'Visiteur::voirTarif/$1');

////////////////////// UC 5 ///////////////////////////
$routes->get('voirhorairestraversees', 'Visiteur::voirHoraires');
$routes->match(['get','post'], '/AfficheHTNumSect/(:num)', 'Visiteur::voirHorairesNumSect/$1');

////////////////////// UC 6 ///////////////////////////
$routes->match(['get','post'],'seconnecter', 'Visiteur::SeConnecter');
$routes->match(['get','post'], 'sedeconnecter', 'Visiteur::seDeconnecter');

////////////////////// UC 7 ///////////////////////////
$routes->match(['get','post'], '/Reservetraversee/(:num)', 'Visiteur::voirReservetrav/$1');

////////////////////// UC 8 ///////////////////////////
$routes->match(['get','post'], 'compterendu', 'Visiteur::voirCompteRendu');

////////////////////// UC 9 ///////////////////////////
$routes->match(['get','post'],'modifcompte', 'Client::ModifCompte');

////////////////////// UC 10 ///////////////////////////
$routes->match(['get','post'],'historiquereservation', 'Client::HistoriqueReservation');

////////////////////// UC Android ///////////////////////////
$routes->get('reservations/new', 'Reservation::new');
$routes->post('reservations', 'Reservation::create');
$routes->get('reservations', 'Reservation::index');
$routes->get('reservations/(:segment)', 'Reservation::show/$1');
$routes->get('reservations/(:segment)/edit', 'Reservation::edit/$1');
$routes->put('reservations/(:segment)', 'Reservation::update/$1');
$routes->patch('reservations/(:segment)', 'Reservation::update/$1');
$routes->delete('reservations/(:segment)', 'Reservation::delete/$1');