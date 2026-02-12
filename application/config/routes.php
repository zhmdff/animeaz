<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| -------------------------------------------------------------------------
| URI ROUTING
| -------------------------------------------------------------------------
| This file lets you re-map URI requests to specific controller functions.
|
| Typically there is a one-to-one relationship between a URL string
| and its corresponding controller class/method. The segments in a
| URL normally follow this pattern:
|
|	example.com/class/method/id/
|
| In some instances, however, you may want to remap this relationship
| so that a different class/function is called than the one
| corresponding to the URL.
|
| Please see the user guide for complete details:
|
|	https://codeigniter.com/userguide3/general/routing.html
|
| -------------------------------------------------------------------------
| RESERVED ROUTES
| -------------------------------------------------------------------------
|
| There are three reserved routes:
|
|	$route['default_controller'] = 'welcome';
|
| This route indicates which controller class should be loaded if the
| URI contains no data. In the above example, the "welcome" class
| would be loaded.
|
|	$route['404_override'] = 'errors/page_missing';
|
| This route will tell the Router which controller/method to use if those
| provided in the URL cannot be matched to a valid route.
|
|	$route['translate_uri_dashes'] = FALSE;
|
| This is not exactly a route, but allows you to automatically route
| controller and method names that contain dashes. '-' isn't a valid
| class or method name character, so it requires translation.
| When you set this option to TRUE, it will replace ALL dashes in the
| controller and method URI segments.
|
| Examples:	my-controller/index	-> my_controller/index
|		my-controller/my-method	-> my_controller/my_method
*/
$route['default_controller'] = 'UserController';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;

$route['admin_login'] = 'AdminController/index';
$route['admin_login_act'] = 'AdminController/login_act';
$route['admin_log_out']     = 'AdminController/log_out';
$route['admin_dashboard'] = 'AdminController/dashboard';

$route['login']                 = 'UserController/login';
$route['signup']                = 'UserController/signup';
$route['anime_details/(:any)']  = 'UserController/anime_details/$1';
$route['anime_watch']           = 'UserController/anime_watch';
$route['categories']            = 'UserController/categories';
$route['blog']                  = 'UserController/blog';
$route['blog_details']          = 'UserController/blog_details';

$route['anime_list']               = 'AdminController/anime_list';
$route['anime_add']                = 'AdminController/anime_add';
$route['anime_add_act']            = 'AdminController/anime_add_act';
$route['anime_view/(:any)']        = 'AdminController/anime_view/$1';
$route['anime_edit/(:any)']        = 'AdminController/anime_edit/$1';
$route['anime_edit_act/(:any)']    = 'AdminController/anime_edit_act/$1';
$route['anime_delete/(:any)']      = 'AdminController/anime_delete/$1';