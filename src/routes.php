<?php

namespace PHPMaker2021\Xixitivi;

use Slim\App;
use Slim\Routing\RouteCollectorProxy;

// Handle Routes
return function (App $app) {
    // log_cctv
    $app->any('/logcctvlist[/{id}]', LogCctvController::class . ':list')->add(PermissionMiddleware::class)->setName('logcctvlist-log_cctv-list'); // list
    $app->any('/logcctvadd[/{id}]', LogCctvController::class . ':add')->add(PermissionMiddleware::class)->setName('logcctvadd-log_cctv-add'); // add
    $app->any('/logcctvview[/{id}]', LogCctvController::class . ':view')->add(PermissionMiddleware::class)->setName('logcctvview-log_cctv-view'); // view
    $app->any('/logcctvedit[/{id}]', LogCctvController::class . ':edit')->add(PermissionMiddleware::class)->setName('logcctvedit-log_cctv-edit'); // edit
    $app->any('/logcctvdelete[/{id}]', LogCctvController::class . ':delete')->add(PermissionMiddleware::class)->setName('logcctvdelete-log_cctv-delete'); // delete
    $app->any('/logcctvsearch', LogCctvController::class . ':search')->add(PermissionMiddleware::class)->setName('logcctvsearch-log_cctv-search'); // search
    $app->group(
        '/log_cctv',
        function (RouteCollectorProxy $group) {
            $group->any('/' . Config("LIST_ACTION") . '[/{id}]', LogCctvController::class . ':list')->add(PermissionMiddleware::class)->setName('log_cctv/list-log_cctv-list-2'); // list
            $group->any('/' . Config("ADD_ACTION") . '[/{id}]', LogCctvController::class . ':add')->add(PermissionMiddleware::class)->setName('log_cctv/add-log_cctv-add-2'); // add
            $group->any('/' . Config("VIEW_ACTION") . '[/{id}]', LogCctvController::class . ':view')->add(PermissionMiddleware::class)->setName('log_cctv/view-log_cctv-view-2'); // view
            $group->any('/' . Config("EDIT_ACTION") . '[/{id}]', LogCctvController::class . ':edit')->add(PermissionMiddleware::class)->setName('log_cctv/edit-log_cctv-edit-2'); // edit
            $group->any('/' . Config("DELETE_ACTION") . '[/{id}]', LogCctvController::class . ':delete')->add(PermissionMiddleware::class)->setName('log_cctv/delete-log_cctv-delete-2'); // delete
            $group->any('/' . Config("SEARCH_ACTION") . '', LogCctvController::class . ':search')->add(PermissionMiddleware::class)->setName('log_cctv/search-log_cctv-search-2'); // search
        }
    );

    // log_nvr
    $app->any('/lognvrlist[/{id}]', LogNvrController::class . ':list')->add(PermissionMiddleware::class)->setName('lognvrlist-log_nvr-list'); // list
    $app->any('/lognvradd[/{id}]', LogNvrController::class . ':add')->add(PermissionMiddleware::class)->setName('lognvradd-log_nvr-add'); // add
    $app->any('/lognvrview[/{id}]', LogNvrController::class . ':view')->add(PermissionMiddleware::class)->setName('lognvrview-log_nvr-view'); // view
    $app->any('/lognvredit[/{id}]', LogNvrController::class . ':edit')->add(PermissionMiddleware::class)->setName('lognvredit-log_nvr-edit'); // edit
    $app->any('/lognvrdelete[/{id}]', LogNvrController::class . ':delete')->add(PermissionMiddleware::class)->setName('lognvrdelete-log_nvr-delete'); // delete
    $app->any('/lognvrsearch', LogNvrController::class . ':search')->add(PermissionMiddleware::class)->setName('lognvrsearch-log_nvr-search'); // search
    $app->group(
        '/log_nvr',
        function (RouteCollectorProxy $group) {
            $group->any('/' . Config("LIST_ACTION") . '[/{id}]', LogNvrController::class . ':list')->add(PermissionMiddleware::class)->setName('log_nvr/list-log_nvr-list-2'); // list
            $group->any('/' . Config("ADD_ACTION") . '[/{id}]', LogNvrController::class . ':add')->add(PermissionMiddleware::class)->setName('log_nvr/add-log_nvr-add-2'); // add
            $group->any('/' . Config("VIEW_ACTION") . '[/{id}]', LogNvrController::class . ':view')->add(PermissionMiddleware::class)->setName('log_nvr/view-log_nvr-view-2'); // view
            $group->any('/' . Config("EDIT_ACTION") . '[/{id}]', LogNvrController::class . ':edit')->add(PermissionMiddleware::class)->setName('log_nvr/edit-log_nvr-edit-2'); // edit
            $group->any('/' . Config("DELETE_ACTION") . '[/{id}]', LogNvrController::class . ':delete')->add(PermissionMiddleware::class)->setName('log_nvr/delete-log_nvr-delete-2'); // delete
            $group->any('/' . Config("SEARCH_ACTION") . '', LogNvrController::class . ':search')->add(PermissionMiddleware::class)->setName('log_nvr/search-log_nvr-search-2'); // search
        }
    );

    // mst_cctv
    $app->any('/mstcctvlist[/{id}]', MstCctvController::class . ':list')->add(PermissionMiddleware::class)->setName('mstcctvlist-mst_cctv-list'); // list
    $app->any('/mstcctvadd[/{id}]', MstCctvController::class . ':add')->add(PermissionMiddleware::class)->setName('mstcctvadd-mst_cctv-add'); // add
    $app->any('/mstcctvview[/{id}]', MstCctvController::class . ':view')->add(PermissionMiddleware::class)->setName('mstcctvview-mst_cctv-view'); // view
    $app->any('/mstcctvedit[/{id}]', MstCctvController::class . ':edit')->add(PermissionMiddleware::class)->setName('mstcctvedit-mst_cctv-edit'); // edit
    $app->any('/mstcctvdelete[/{id}]', MstCctvController::class . ':delete')->add(PermissionMiddleware::class)->setName('mstcctvdelete-mst_cctv-delete'); // delete
    $app->any('/mstcctvsearch', MstCctvController::class . ':search')->add(PermissionMiddleware::class)->setName('mstcctvsearch-mst_cctv-search'); // search
    $app->group(
        '/mst_cctv',
        function (RouteCollectorProxy $group) {
            $group->any('/' . Config("LIST_ACTION") . '[/{id}]', MstCctvController::class . ':list')->add(PermissionMiddleware::class)->setName('mst_cctv/list-mst_cctv-list-2'); // list
            $group->any('/' . Config("ADD_ACTION") . '[/{id}]', MstCctvController::class . ':add')->add(PermissionMiddleware::class)->setName('mst_cctv/add-mst_cctv-add-2'); // add
            $group->any('/' . Config("VIEW_ACTION") . '[/{id}]', MstCctvController::class . ':view')->add(PermissionMiddleware::class)->setName('mst_cctv/view-mst_cctv-view-2'); // view
            $group->any('/' . Config("EDIT_ACTION") . '[/{id}]', MstCctvController::class . ':edit')->add(PermissionMiddleware::class)->setName('mst_cctv/edit-mst_cctv-edit-2'); // edit
            $group->any('/' . Config("DELETE_ACTION") . '[/{id}]', MstCctvController::class . ':delete')->add(PermissionMiddleware::class)->setName('mst_cctv/delete-mst_cctv-delete-2'); // delete
            $group->any('/' . Config("SEARCH_ACTION") . '', MstCctvController::class . ':search')->add(PermissionMiddleware::class)->setName('mst_cctv/search-mst_cctv-search-2'); // search
        }
    );

    // mst_nvr
    $app->any('/mstnvrlist[/{id}]', MstNvrController::class . ':list')->add(PermissionMiddleware::class)->setName('mstnvrlist-mst_nvr-list'); // list
    $app->any('/mstnvradd[/{id}]', MstNvrController::class . ':add')->add(PermissionMiddleware::class)->setName('mstnvradd-mst_nvr-add'); // add
    $app->any('/mstnvrview[/{id}]', MstNvrController::class . ':view')->add(PermissionMiddleware::class)->setName('mstnvrview-mst_nvr-view'); // view
    $app->any('/mstnvredit[/{id}]', MstNvrController::class . ':edit')->add(PermissionMiddleware::class)->setName('mstnvredit-mst_nvr-edit'); // edit
    $app->any('/mstnvrdelete[/{id}]', MstNvrController::class . ':delete')->add(PermissionMiddleware::class)->setName('mstnvrdelete-mst_nvr-delete'); // delete
    $app->any('/mstnvrsearch', MstNvrController::class . ':search')->add(PermissionMiddleware::class)->setName('mstnvrsearch-mst_nvr-search'); // search
    $app->group(
        '/mst_nvr',
        function (RouteCollectorProxy $group) {
            $group->any('/' . Config("LIST_ACTION") . '[/{id}]', MstNvrController::class . ':list')->add(PermissionMiddleware::class)->setName('mst_nvr/list-mst_nvr-list-2'); // list
            $group->any('/' . Config("ADD_ACTION") . '[/{id}]', MstNvrController::class . ':add')->add(PermissionMiddleware::class)->setName('mst_nvr/add-mst_nvr-add-2'); // add
            $group->any('/' . Config("VIEW_ACTION") . '[/{id}]', MstNvrController::class . ':view')->add(PermissionMiddleware::class)->setName('mst_nvr/view-mst_nvr-view-2'); // view
            $group->any('/' . Config("EDIT_ACTION") . '[/{id}]', MstNvrController::class . ':edit')->add(PermissionMiddleware::class)->setName('mst_nvr/edit-mst_nvr-edit-2'); // edit
            $group->any('/' . Config("DELETE_ACTION") . '[/{id}]', MstNvrController::class . ':delete')->add(PermissionMiddleware::class)->setName('mst_nvr/delete-mst_nvr-delete-2'); // delete
            $group->any('/' . Config("SEARCH_ACTION") . '', MstNvrController::class . ':search')->add(PermissionMiddleware::class)->setName('mst_nvr/search-mst_nvr-search-2'); // search
        }
    );

    // v_php_ms_login
    $app->any('/vphpmsloginlist[/{lg_nik}]', VPhpMsLoginController::class . ':list')->add(PermissionMiddleware::class)->setName('vphpmsloginlist-v_php_ms_login-list'); // list
    $app->group(
        '/v_php_ms_login',
        function (RouteCollectorProxy $group) {
            $group->any('/' . Config("LIST_ACTION") . '[/{lg_nik}]', VPhpMsLoginController::class . ':list')->add(PermissionMiddleware::class)->setName('v_php_ms_login/list-v_php_ms_login-list-2'); // list
        }
    );

    // userlevelpermissions
    $app->any('/userlevelpermissionslist[/{userlevelid}/{_tablename}]', UserlevelpermissionsController::class . ':list')->add(PermissionMiddleware::class)->setName('userlevelpermissionslist-userlevelpermissions-list'); // list
    $app->any('/userlevelpermissionsadd[/{userlevelid}/{_tablename}]', UserlevelpermissionsController::class . ':add')->add(PermissionMiddleware::class)->setName('userlevelpermissionsadd-userlevelpermissions-add'); // add
    $app->any('/userlevelpermissionsview[/{userlevelid}/{_tablename}]', UserlevelpermissionsController::class . ':view')->add(PermissionMiddleware::class)->setName('userlevelpermissionsview-userlevelpermissions-view'); // view
    $app->any('/userlevelpermissionsedit[/{userlevelid}/{_tablename}]', UserlevelpermissionsController::class . ':edit')->add(PermissionMiddleware::class)->setName('userlevelpermissionsedit-userlevelpermissions-edit'); // edit
    $app->any('/userlevelpermissionsdelete[/{userlevelid}/{_tablename}]', UserlevelpermissionsController::class . ':delete')->add(PermissionMiddleware::class)->setName('userlevelpermissionsdelete-userlevelpermissions-delete'); // delete
    $app->group(
        '/userlevelpermissions',
        function (RouteCollectorProxy $group) {
            $group->any('/' . Config("LIST_ACTION") . '[/{userlevelid}/{_tablename}]', UserlevelpermissionsController::class . ':list')->add(PermissionMiddleware::class)->setName('userlevelpermissions/list-userlevelpermissions-list-2'); // list
            $group->any('/' . Config("ADD_ACTION") . '[/{userlevelid}/{_tablename}]', UserlevelpermissionsController::class . ':add')->add(PermissionMiddleware::class)->setName('userlevelpermissions/add-userlevelpermissions-add-2'); // add
            $group->any('/' . Config("VIEW_ACTION") . '[/{userlevelid}/{_tablename}]', UserlevelpermissionsController::class . ':view')->add(PermissionMiddleware::class)->setName('userlevelpermissions/view-userlevelpermissions-view-2'); // view
            $group->any('/' . Config("EDIT_ACTION") . '[/{userlevelid}/{_tablename}]', UserlevelpermissionsController::class . ':edit')->add(PermissionMiddleware::class)->setName('userlevelpermissions/edit-userlevelpermissions-edit-2'); // edit
            $group->any('/' . Config("DELETE_ACTION") . '[/{userlevelid}/{_tablename}]', UserlevelpermissionsController::class . ':delete')->add(PermissionMiddleware::class)->setName('userlevelpermissions/delete-userlevelpermissions-delete-2'); // delete
        }
    );

    // userlevels
    $app->any('/userlevelslist[/{userlevelid}]', UserlevelsController::class . ':list')->add(PermissionMiddleware::class)->setName('userlevelslist-userlevels-list'); // list
    $app->any('/userlevelsadd[/{userlevelid}]', UserlevelsController::class . ':add')->add(PermissionMiddleware::class)->setName('userlevelsadd-userlevels-add'); // add
    $app->any('/userlevelsview[/{userlevelid}]', UserlevelsController::class . ':view')->add(PermissionMiddleware::class)->setName('userlevelsview-userlevels-view'); // view
    $app->any('/userlevelsedit[/{userlevelid}]', UserlevelsController::class . ':edit')->add(PermissionMiddleware::class)->setName('userlevelsedit-userlevels-edit'); // edit
    $app->any('/userlevelsdelete[/{userlevelid}]', UserlevelsController::class . ':delete')->add(PermissionMiddleware::class)->setName('userlevelsdelete-userlevels-delete'); // delete
    $app->group(
        '/userlevels',
        function (RouteCollectorProxy $group) {
            $group->any('/' . Config("LIST_ACTION") . '[/{userlevelid}]', UserlevelsController::class . ':list')->add(PermissionMiddleware::class)->setName('userlevels/list-userlevels-list-2'); // list
            $group->any('/' . Config("ADD_ACTION") . '[/{userlevelid}]', UserlevelsController::class . ':add')->add(PermissionMiddleware::class)->setName('userlevels/add-userlevels-add-2'); // add
            $group->any('/' . Config("VIEW_ACTION") . '[/{userlevelid}]', UserlevelsController::class . ':view')->add(PermissionMiddleware::class)->setName('userlevels/view-userlevels-view-2'); // view
            $group->any('/' . Config("EDIT_ACTION") . '[/{userlevelid}]', UserlevelsController::class . ':edit')->add(PermissionMiddleware::class)->setName('userlevels/edit-userlevels-edit-2'); // edit
            $group->any('/' . Config("DELETE_ACTION") . '[/{userlevelid}]', UserlevelsController::class . ':delete')->add(PermissionMiddleware::class)->setName('userlevels/delete-userlevels-delete-2'); // delete
        }
    );

    // users
    $app->any('/userslist[/{id}]', UsersController::class . ':list')->add(PermissionMiddleware::class)->setName('userslist-users-list'); // list
    $app->any('/usersadd[/{id}]', UsersController::class . ':add')->add(PermissionMiddleware::class)->setName('usersadd-users-add'); // add
    $app->any('/usersview[/{id}]', UsersController::class . ':view')->add(PermissionMiddleware::class)->setName('usersview-users-view'); // view
    $app->any('/usersedit[/{id}]', UsersController::class . ':edit')->add(PermissionMiddleware::class)->setName('usersedit-users-edit'); // edit
    $app->any('/usersdelete[/{id}]', UsersController::class . ':delete')->add(PermissionMiddleware::class)->setName('usersdelete-users-delete'); // delete
    $app->group(
        '/users',
        function (RouteCollectorProxy $group) {
            $group->any('/' . Config("LIST_ACTION") . '[/{id}]', UsersController::class . ':list')->add(PermissionMiddleware::class)->setName('users/list-users-list-2'); // list
            $group->any('/' . Config("ADD_ACTION") . '[/{id}]', UsersController::class . ':add')->add(PermissionMiddleware::class)->setName('users/add-users-add-2'); // add
            $group->any('/' . Config("VIEW_ACTION") . '[/{id}]', UsersController::class . ':view')->add(PermissionMiddleware::class)->setName('users/view-users-view-2'); // view
            $group->any('/' . Config("EDIT_ACTION") . '[/{id}]', UsersController::class . ':edit')->add(PermissionMiddleware::class)->setName('users/edit-users-edit-2'); // edit
            $group->any('/' . Config("DELETE_ACTION") . '[/{id}]', UsersController::class . ':delete')->add(PermissionMiddleware::class)->setName('users/delete-users-delete-2'); // delete
        }
    );

    // dashboard2
    $app->any('/dashboard2[/{params:.*}]', Dashboard2Controller::class)->add(PermissionMiddleware::class)->setName('dashboard2-dashboard2-custom'); // custom

    // error
    $app->any('/error', OthersController::class . ':error')->add(PermissionMiddleware::class)->setName('error');

    // personal_data
    $app->any('/personaldata', OthersController::class . ':personaldata')->add(PermissionMiddleware::class)->setName('personaldata');

    // login
    $app->any('/login', OthersController::class . ':login')->add(PermissionMiddleware::class)->setName('login');

    // change_password
    $app->any('/changepassword', OthersController::class . ':changepassword')->add(PermissionMiddleware::class)->setName('changepassword');

    // logout
    $app->any('/logout', OthersController::class . ':logout')->add(PermissionMiddleware::class)->setName('logout');

    // Swagger
    $app->get('/' . Config("SWAGGER_ACTION"), OthersController::class . ':swagger')->setName(Config("SWAGGER_ACTION")); // Swagger

    // Index
    $app->any('/[index]', OthersController::class . ':index')->add(PermissionMiddleware::class)->setName('index');

    // Route Action event
    if (function_exists(PROJECT_NAMESPACE . "Route_Action")) {
        Route_Action($app);
    }

    /**
     * Catch-all route to serve a 404 Not Found page if none of the routes match
     * NOTE: Make sure this route is defined last.
     */
    $app->map(
        ['GET', 'POST', 'PUT', 'DELETE', 'PATCH'],
        '/{routes:.+}',
        function ($request, $response, $params) {
            $error = [
                "statusCode" => "404",
                "error" => [
                    "class" => "text-warning",
                    "type" => Container("language")->phrase("Error"),
                    "description" => str_replace("%p", $params["routes"], Container("language")->phrase("PageNotFound")),
                ],
            ];
            Container("flash")->addMessage("error", $error);
            return $response->withStatus(302)->withHeader("Location", GetUrl("error")); // Redirect to error page
        }
    );
};
