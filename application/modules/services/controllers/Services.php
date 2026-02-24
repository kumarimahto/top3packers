<?php if (! defined('BASEPATH')) exit('No direct script access allowed');
class Services extends MX_Controller
{

    function homeRelocation()
{
    $data['title'] = "";
    $data['description'] = "";
    $data['module'] = "services";
    $data['view_file'] = "home_relocation";
    echo Modules::run('template/layout2', $data);
}

function office()
{
    $data['title'] = "";
    $data['description'] = "";
    $data['module'] = "services";
    $data['view_file'] = "office";
    echo Modules::run('template/layout2', $data);
}

function car()
{
    $data['title'] = "";
    $data['description'] = "";
    $data['module'] = "services";
    $data['view_file'] = "car";
    echo Modules::run('template/layout2', $data);
}

// function courier()
// {
//     $data['title'] = "";
//     $data['description'] = "";
//     $data['module'] = "services";
//     $data['view_file'] = "courier";
//     echo Modules::run('template/layout2', $data);
// }


// function insurance()
// {
//     $data['title'] = "";
//     $data['description'] = "";
//     $data['module'] = "services";
//     $data['view_file'] = "insurance";
//     echo Modules::run('template/layout2', $data);
// }

function packing()
{
    $data['title'] = "";
    $data['description'] = "";
    $data['module'] = "services";
    $data['view_file'] = "paking";
    echo Modules::run('template/layout2', $data);
}

function bikeTransportation()
{
    $data['title'] = "";
    $data['description'] = "";
    $data['module'] = "services";
    $data['view_file'] = "bike_transportation";
    echo Modules::run('template/layout2', $data);
}
function warehouse()
{
    $data['title'] = "";
    $data['description'] = "";
    $data['module'] = "services";
    $data['view_file'] = "warehouse";
    echo Modules::run('template/layout2', $data);
}
function loading()
{
    $data['title'] = "";
    $data['description'] = "";
    $data['module'] = "services";
    $data['view_file'] = "loading";
    echo Modules::run('template/layout2', $data);
}
function commercialShifting()
{
    $data['title'] = "";
    $data['description'] = "";
    $data['module'] = "services";
    $data['view_file'] = "commercial_shifting";
    echo Modules::run('template/layout2', $data);
}
function index()
{
    $data['title'] = "";
    $data['description'] = "";
    $data['module'] = "services";
    $data['view_file'] = "service";
    echo Modules::run('template/layout2', $data);
}
}