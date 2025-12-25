<?php
use Bitrix\Main\Page\Asset;
if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
IncludeTemplateLangFile(__FILE__);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="friendbook">
    <meta name="keywords" content="friendbook">
    <meta name="author" content="friendbook">
    
    <?$APPLICATION->ShowHead()?>

    <!--Google font-->
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700;900&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700;800;900&display=swap"
        rel="stylesheet">

    <!-- Theme css -->
    <link id="change-link" rel="stylesheet" type="text/css" href="<?=SITE_TEMPLATE_PATH?>/assets/css/style-1.css">

    <title><?$APPLICATION->ShowTitle()?></title>
    <link rel="icon" href="<?=SITE_TEMPLATE_PATH?>/assets/images/favicon.png" type="image/x-icon" />
</head>

<body>
    <div id="panel"><?$APPLICATION->ShowPanel();?></div>

    <!-- loader start -->
    <div class="pre-loader">
        <!-- header start -->
        <header>
            <div class="mobile-fix-menu"></div>
            <div class="container-fluid custom-padding">
                <div class="header-section">
                    <div class="header-left">
                        <div class="brand-logo">
                            <a href="/">
                                <img src="<?=SITE_TEMPLATE_PATH?>/assets/images/icon/logo.png" alt="logo" class="img-fluid blur-up lazyload">
                            </a>
                        </div>
                        <div class="search-box">
                            <i data-feather="search" class="icon iw-16 icon-light"></i>
                            <input type="text" class="form-control" placeholder="find friends...">
                        </div>
                        <ul class="btn-group">
                            <li class="header-btn home-btn">
                                <a class="main-link" href="/">
                                    <i class="icon-light stroke-width-3 iw-16 ih-16" data-feather="home"></i>
                                </a>
                            </li>
                            <li class="header-btn custom-dropdown dropdown-lg add-friend">
                                <a class="main-link" href="javascript:void(0)" data-bs-toggle="dropdown"
                                    aria-haspopup="true" aria-expanded="false">
                                    <i class="icon-light stroke-width-3 iw-16 ih-16" data-feather="user-plus"></i>
                                </a>
                                <div class="dropdown-menu">
                                    <div class="dropdown-header">
                                        <span>friend request</span>
                                        <div class="mobile-close">
                                            <h5>close</h5>
                                        </div>
                                    </div>
                                    <div class="dropdown-content">
                                        <ul class="friend-list">
                                            <li>
                                                <div class="media">
                                                    <img src="<?=SITE_TEMPLATE_PATH?>/assets/images/user-sm/5.jpg" alt="user">
                                                    <div class="media-body">
                                                        <div>
                                                            <h5 class="mt-0">Paige Turner</h5>
                                                            <h6> 1 mutual friend</h6>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="action-btns">
                                                    <button type="button" class="btn btn-solid">confirm</button>
                                                    <button type="button" class="btn btn-outline ms-1">delete</button>
                                                </div>
                                            </li>
                                            <li>
                                                <div class="media">
                                                    <img src="<?=SITE_TEMPLATE_PATH?>/assets/images/user-sm/6.jpg" alt="user">
                                                    <div class="media-body">
                                                        <div>
                                                            <h5 class="mt-0">Paige Turner</h5>
                                                            <h6> 1 mutual friend</h6>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="action-btns">
                                                    <button type="button" class="btn btn-solid">confirm</button>
                                                    <button type="button" class="btn btn-outline ms-1">delete</button>
                                                </div>
                                            </li>
                                            <li>
                                                <div class="media">
                                                    <img src="<?=SITE_TEMPLATE_PATH?>/assets/images/user-sm/7.jpg" alt="user">
                                                    <div class="media-body">
                                                        <div>
                                                            <h5 class="mt-0">Paige Turner</h5>
                                                            <h6> 1 mutual friend</h6>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="action-btns">
                                                    <button type="button" class="btn btn-solid">confirm</button>
                                                    <button type="button" class="btn btn-outline ms-1">delete</button>
                                                </div>
                                            </li>
                                            <li>
                                                <div class="media">
                                                    <img src="<?=SITE_TEMPLATE_PATH?>/assets/images/user-sm/2.jpg" alt="user">
                                                    <div class="media-body">
                                                        <div>
                                                            <h5 class="mt-0">Paige Turner</h5>
                                                            <h6> 1 mutual friend</h6>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="action-btns">
                                                    <button type="button" class="btn btn-solid">confirm</button>
                                                    <button type="button" class="btn btn-outline ms-1">delete</button>
                                                </div>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </li>
                        </ul>
                    </div>
                    <div class="header-right">
                        <div class="post-stats">
                            <ul>
                                <li>
                                    <a href="#">
                                        <h3>326</h3>
                                        <span>total posts</span>
                                    </a>
                                </li>
                                <li>
                                    <a href="#">
                                        <h3>2456</h3>
                                        <span>total friends</span>
                                    </a>
                                </li>
                            </ul>
                        </div>
                        <ul class="option-list">
                            <li class="header-btn custom-dropdown dropdown-lg btn-group message-btn">
                                <a class="main-link" href="javascript:void(0)" data-bs-toggle="dropdown"
                                    aria-haspopup="true" aria-expanded="false">
                                    <i class="icon-light stroke-width-3 iw-16 ih-16"
                                        data-feather="message-circle"></i><span class="count success">2</span>
                                </a>
                                <div class="dropdown-menu dropdown-menu-right">
                                    <div class="dropdown-header">
                                        <div class="left-title">
                                            <span>messages</span>
                                        </div>
                                        <div class="right-option">
                                            <ul>
                                                <li>
                                                    <a href="#">
                                                        <i class="iw-16 ih-16" data-feather="maximize"></i>
                                                    </a>
                                                </li>
                                                <li>
                                                    <a href="#">
                                                        <i class="iw-16 ih-16" data-feather="edit"></i>
                                                    </a>
                                                </li>
                                                <li>
                                                    <a href="#">
                                                        <i class="iw-16 ih-16" data-feather="more-horizontal"></i>
                                                    </a>
                                                </li>
                                            </ul>
                                        </div>
                                        <div class="mobile-close">
                                            <h5>close</h5>
                                        </div>
                                    </div>
                                    <div class="search-bar input-style icon-left">
                                        <i class="iw-16 ih-16 icon" data-feather="search"></i>
                                        <input type="text" class="form-control" placeholder="search messages...">
                                    </div>
                                    <div class="dropdown-content">
                                        <ul class="friend-list">
                                            <li>
                                                <a href="#">
                                                    <div class="media">
                                                        <img src="<?=SITE_TEMPLATE_PATH?>/assets/images/user-sm/1.jpg" alt="user">
                                                        <div class="media-body">
                                                            <div>
                                                                <h5 class="mt-0">Paige Turner</h5>
                                                                <h6>Are you there ?</h6>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="active-status">
                                                        <span class="active"></span>
                                                    </div>
                                                </a>
                                            </li>
                                            <li>
                                                <a href="#">
                                                    <div class="media">
                                                        <img src="<?=SITE_TEMPLATE_PATH?>/assets/images/user-sm/2.jpg" alt="user">
                                                        <div class="media-body">
                                                            <div>
                                                                <h5 class="mt-0">Paige Turner</h5>
                                                                <h6>Are you there ?</h6>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </a>
                                            </li>
                                            <li>
                                                <a href="#">
                                                    <div class="media">
                                                        <img src="<?=SITE_TEMPLATE_PATH?>/assets/images/user-sm/3.jpg" alt="user">
                                                        <div class="media-body">
                                                            <div>
                                                                <h5 class="mt-0">Bob Frapples</h5>
                                                                <h6>hello ! how are you ?</h6>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="active-status">
                                                        <span class="offline"></span>
                                                    </div>
                                                </a>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </li>
                            <li class="header-btn custom-dropdown">
                                <a class="main-link" href="javascript:void(0)">
                                    <i class="icon-light stroke-width-3 iw-16 ih-16" data-feather="moon"></i>
                                </a>
                                <a class="main-link d-none" href="javascript:void(0)">
                                    <i class="icon-light stroke-width-3 iw-16 ih-16" data-feather="sun"></i>
                                </a>
                            </li>
                            <li class="header-btn custom-dropdown d-md-none d-block app-btn">
                                <a class="main-link" href="javascript:void(0)">
                                    <i class="icon-light stroke-width-3 iw-16 ih-16" data-feather="grid"></i>
                                </a>
                                <div class="overlay-bg app-overlay"></div>
                                <div class="app-box">
                                    <div class="container">
                                        <div class="row">
                                            <div class="col-12">
                                                <div class="app-list">
                                                    <ul>
                                                        <li>
                                                            <a href="index.html">
                                                                <div class="app-icon">
                                                                    <i data-feather="file"></i>
                                                                </div>
                                                                <h5>Newsfeed</h5>
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a href="profile.html">
                                                                <div class="app-icon">
                                                                    <i data-feather="user"></i>
                                                                </div>
                                                                <h5>Profile</h5>
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a href="friends.html">
                                                                <div class="app-icon">
                                                                    <i data-feather="users"></i>
                                                                </div>
                                                                <h5>Friends</h5>
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a href="games.html">
                                                                <div class="app-icon">
                                                                    <i data-feather="gamepad"></i>
                                                                </div>
                                                                <h5>Games</h5>
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a href="chat.html">
                                                                <div class="app-icon">
                                                                    <i data-feather="message-square"></i>
                                                                </div>
                                                                <h5>Chat</h5>
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a href="birthday.html">
                                                                <div class="app-icon">
                                                                    <i data-feather="gift"></i>
                                                                </div>
                                                                <h5>Birthday</h5>
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a href="weather.html">
                                                                <div class="app-icon">
                                                                    <i data-feather="cloud"></i>
                                                                </div>
                                                                <h5>Weather</h5>
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a href="blog.html">
                                                                <div class="app-icon">
                                                                    <i data-feather="book-open"></i>
                                                                </div>
                                                                <h5>Blog</h5>
                                                            </a>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </header>
        <!-- header end -->