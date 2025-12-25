<?
use Bitrix\Main\Page\Asset;
if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
IncludeTemplateLangFile(__FILE__);
?><!doctype html>
<html lang="zxx">
<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">

    <?$APPLICATION->ShowHead()?>

    <?CJSCore::Init(array('ajax'));?>
    <!-- Links of CSS files -->
    <?
    Asset::getInstance()->addCss(SITE_TEMPLATE_PATH . "/assets/loading/loading.css");
    Asset::getInstance()->addCss(SITE_TEMPLATE_PATH . "/assets/css/font-awesome.css");
    Asset::getInstance()->addCss(SITE_TEMPLATE_PATH . "/assets/css/all.min.css");
    Asset::getInstance()->addCss(SITE_TEMPLATE_PATH . "/assets/css/bootstrap.min.css");
    Asset::getInstance()->addCss(SITE_TEMPLATE_PATH . "/assets/css/animate.min.css");
    Asset::getInstance()->addCss(SITE_TEMPLATE_PATH . "/assets/css/flaticon.css");
    Asset::getInstance()->addCss(SITE_TEMPLATE_PATH . "/assets/css/remixicon.css");
    Asset::getInstance()->addCss(SITE_TEMPLATE_PATH . "/assets/css/jquery-ui.min.css");
    Asset::getInstance()->addCss(SITE_TEMPLATE_PATH . "/assets/css/magnific-popup.min.css");
    Asset::getInstance()->addCss(SITE_TEMPLATE_PATH . "/assets/css/simplebar.min.css");
    Asset::getInstance()->addCss(SITE_TEMPLATE_PATH . "/assets/css/metismenu.min.css");
    Asset::getInstance()->addCss(SITE_TEMPLATE_PATH . "/assets/css/owl.carousel.min.css");
    Asset::getInstance()->addCss(SITE_TEMPLATE_PATH . "/assets/css/owl.carousel.min.css");
    Asset::getInstance()->addCss(SITE_TEMPLATE_PATH . "/assets/css/owl.theme.default.min.css");
    Asset::getInstance()->addCss(SITE_TEMPLATE_PATH . "/assets/css/responsive_correct.css");
    Asset::getInstance()->addCss(SITE_TEMPLATE_PATH . "/assets/css/style.css");
    Asset::getInstance()->addCss(SITE_TEMPLATE_PATH . "/assets/css/responsive.css");
    Asset::getInstance()->addCss(SITE_TEMPLATE_PATH . "/assets/css/dropbtn.css");
    Asset::getInstance()->addCss(SITE_TEMPLATE_PATH . "/assets/css/dropbtn2.css");
	Asset::getInstance()->addCss(SITE_TEMPLATE_PATH . "/assets/js/magnific-popup-master/magnific-popup.css");
	Asset::getInstance()->addCss(SITE_TEMPLATE_PATH . "/assets/css/bootstrap-fileupload.css");	
    Asset::getInstance()->addCss(SITE_TEMPLATE_PATH . "/assets/css/otsiv.css");
    ?>
    <title><?$APPLICATION->ShowTitle()?></title>

    <link rel="icon" href="<?=SITE_TEMPLATE_PATH?>/images/favicons/favicon.svg" type=" image/svg+xml">
    <link rel="apple-touch-icon" href="<?=SITE_TEMPLATE_PATH?>/images/favicons/favicon.svg">
    <link rel="manifest" href="<?=SITE_TEMPLATE_PATH?>/images/favicons/manifest.webmanifest">
	
	<script src="https://yastatic.net/es5-shims/0.0.2/es5-shims.min.js"></script>
	<script src="https://yastatic.net/share2/share.js"></script>



    <?
        $val = COption::GetOptionString("otzivi", "script_head");
        $val = str_replace("<script", "<script data-skip-moving='true'", $val);
        echo $val;
    ?>

</head>

<body>
<?echo COption::GetOptionString("otzivi", "script_body");?>

<?/**/?>
<!-- Start Preloader Area -->
<div class="preloader-area">
    <div class="spinner">
        <div class="inner">
            <div class="disc"></div>
            <div class="disc"></div>
            <div class="disc"></div>
        </div>
    </div>
</div>
<!-- End Preloader Area -->


<!-- Start Main Content Wrapper Area -->
<div class="main-content-wrapper d-flex flex-column">

    <!-- Start Navbar Area -->
    <div class="navbar-area">
        <div class="main-responsive-nav">
            <div class="main-responsive-menu">
                <div class="responsive-burger-menu d-lg-none d-block">
                    <span class="top-bar"></span>
                    <span class="middle-bar"></span>
                    <span class="bottom-bar"></span>
                </div>
            </div>
        </div>

        <div class="main-navbar">
            <nav class="navbar navbar-expand-lg navbar-light">
                <a href="/" class="navbar-brand d-flex align-items-center d-block d-sm-none" style="margin-left: 105px;">
                    <img src="<?=SITE_TEMPLATE_PATH?>/images/logo/logo.svg" alt="otsiv.ru">
                </a>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <div class="navbar-burger-menu me-5">
                        <span class="top-bar"></span>
                        <span class="middle-bar"></span>
                        <span class="bottom-bar"></span>
                    </div>

                    <a href="/" class="navbar-brand d-flex align-items-center">
                        <img src="<?=SITE_TEMPLATE_PATH?>/images/logo/logo.svg" alt="otsiv.ru">
                    </a>

                    <?
                    $blk1 = function()
                    {
                        include($_SERVER["DOCUMENT_ROOT"].SITE_TEMPLATE_PATH."/include/header_search.php");
                    };
                    $blk1();
                    ?>

                    <div class="others-options d-flex align-items-center">

                        <?/*
                        Функционал временно отключили 15.12.2023
                        */?>
                        <?/*
                        <?if ($USER->IsAuthorized()):?>
							<div class="option-item">
								 <div class="balance-nav-item">
										<a href="/personal/balance.php">
												<?
												$rang = \Bitrix\Otzivi\siteusers\userParams::getUserParams('RANG');
												$COINS = \Bitrix\Otzivi\siteusers\userParams::getUserParams('COINS');
												echo \Bitrix\Otzivi\siteusers\userParams::rangText($rang);
												?>																			
										</a> 
										<a href="/personal/order.php" class="addcoins-nav"><i class="fa fa-wallet" style="font-size: 24px;color: #FF3E3E;"></i> <?=$COINS?> монет <span>+</span></a>
								 </div>
							</div>	
						<?endif;?>
                        */?>

                        <?if ($USER->IsAuthorized()):?>
                        <div class="option-item">
                            <div class="dropdown notifications-nav-item"  id="flyreviewmessage">
                                <a href="#" class="dropdown-bs-toggle" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <div class="notifications-btn">
                                        <i class="flaticon-bell"></i>
                                        <span id="flyreviewmessagecount"></span>
                                    </div>
                                </a>

                                <div class="dropdown-menu">
                                    <div class="view-all-review notifications-header d-flex justify-content-between align-items-center">
                                        <h3>&#9998; Я представитель:</h3>
                                    </div>
                                    <div class="comp-review-watcher notifications-header d-flex justify-content-between align-items-center">
                                        <div class="view-all-notifications-btn"><a href="/personal/host_reviews/" class="default-btn">&#128276; Слежу за компаниями:</a></div>
                                    </div>

                                </div>
                            </div>
                        </div>
                        <?endif;?>
                        <div class="option-item">
                            <?include($_SERVER["DOCUMENT_ROOT"].SITE_TEMPLATE_PATH."/include/menu/city.php");?>
                        </div>
                        <div class="option-item">
                            <div class="dropdown profile-nav-item"  style="color: white;">
                                <?include($_SERVER["DOCUMENT_ROOT"].SITE_TEMPLATE_PATH."/include/menu/profile.php");?>
                            </div>
                        </div>
                    </div>
                </div>
            </nav>
        </div>

        <div class="others-option-for-responsive">
            <div class="container">
                <div class="dot-menu">
                    <div class="inner">
                        <div class="circle circle-one"></div>
                        <div class="circle circle-two"></div>
                        <div class="circle circle-three"></div>
                    </div>
                </div>

                <div class="container">
                    <div class="option-inner">
                        <div class="others-options d-flex align-items-center">
                            <?if ($USER->IsAuthorized()):?>
                            <div class="option-item">
                                <div class="dropdown notifications-nav-item">
                                    <a href="#" class="dropdown-bs-toggle" role="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        <div class="notifications-btn">
                                            <i class="flaticon-bell"></i>
                                            <span>1</span>
                                        </div>
                                    </a>

                                    <div class="dropdown-menu">
                                        <div class="notifications-header d-flex justify-content-between align-items-center">
                                            <h3>Notifications</h3>
                                            <i class="flaticon-menu"></i>
                                        </div>
                                        <div class="notifications-body">
                                            <div class="item d-flex justify-content-between align-items-center">
                                                <div class="figure">
                                                    <a href="#"><img src="<?=SITE_TEMPLATE_PATH?>/assets/images/user/user-11.jpg" class="rounded-circle" alt="image"></a>
                                                </div>
                                                <div class="text">
                                                    <h4><a href="#">James Vanwin</a></h4>
                                                    <span>Posted A Comment On Your Status</span>
                                                    <span class="main-color">20 Minites Ago</span>
                                                </div>
                                            </div>
                                            <div class="item d-flex justify-content-between align-items-center">
                                                <div class="figure">
                                                    <a href="#"><img src="<?=SITE_TEMPLATE_PATH?>/assets/images/user/user-12.jpg" class="rounded-circle" alt="image"></a>
                                                </div>
                                                <div class="text">
                                                    <h4><a href="#">Harry Lopez</a></h4>
                                                    <span>Sent You A Friend Request</span>
                                                    <span class="main-color">2 Days Ago</span>
                                                </div>
                                            </div>
                                            <div class="item d-flex justify-content-between align-items-center">
                                                <div class="figure">
                                                    <a href="#"><img src="<?=SITE_TEMPLATE_PATH?>/assets/images/user/user-13.jpg" class="rounded-circle" alt="image"></a>
                                                </div>
                                                <div class="text">
                                                    <h4><a href="#">Matthew Smith</a></h4>
                                                    <span>Add A Photo In Design Group</span>
                                                    <span class="main-color">3 Days Ago</span>
                                                </div>
                                            </div>
                                            <div class="view-all-notifications-btn">
                                                <a href="notifications.html" class="default-btn">View All Notifications</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <?endif;?>
                            <div class="option-item">
                                <div class="dropdown language-option">
                                    <button class="dropdown manu-mobale" type="button" data-ots-toggle="dropbtn" aria-haspopup="true" aria-expanded="false">
                                        <?=$APPLICATION->GetProperty("citychangename","Города")?>
                                    </button>
                                </div>
                            </div>
                            <div class="option-item">
                                <div class="dropdown profile-nav-item" style="color: white;">
                                    <?include($_SERVER["DOCUMENT_ROOT"].SITE_TEMPLATE_PATH."/include/menu/profile.php");?>
                                </div>
                            </div>
                            <div class="option-item">
                                <div class="search-box">
                                    <?php
                                    global $APPLICATION;
                                    $idCity = $APPLICATION->GetProperty("citychangeid","1");
                                    $nameCity = $APPLICATION->GetProperty("citychangename","Города");
                                    ?>
                                    <form action="/org/search/" method="get" role="search">
                                        <input type="hidden" value="<?=$nameCity?>">
                                        <input type="text" name="q" value="<?=$arResult["q"]?>" class="input-search"  placeholder="Найти компанию, сайт, имя, телефон">
                                        <input id="searchcityid" type="hidden" value="<?=$idCity?>" name="cityid">
                                        <button type="submit"><i class="ri-search-line"></i></button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- End Navbar Area -->

    <!-- Start Sidemenu Area -->

    <?$APPLICATION->IncludeComponent("bitrix:menu", "top", array(
        "ROOT_MENU_TYPE" => "top",
        "MENU_CACHE_TYPE" => "N",
        "MENU_CACHE_TIME" => "36000000",
        "MENU_CACHE_USE_GROUPS" => "N",
        "MENU_CACHE_GET_VARS" => array(
        ),
        "MAX_LEVEL" => "1",
        "CHILD_MENU_TYPE" => "top",
        "USE_EXT" => "Y",
        "DELAY" => "N",
        "ALLOW_MULTI_SELECT" => "N"
    ),
        false
    );?>
    <!-- End Sidemenu Area -->

    <!-- Start Content Page Box Area -->
    <div class="content-page-box-area">
	
	<div class="breatcome-content-text d-none d-sm-block">
		<?$APPLICATION->IncludeComponent("bitrix:breadcrumb", "", Array(
			"PATH" => "", // Путь, для которого будет построена навигационная цепочка (по умолчанию, текущий путь)
			"SITE_ID" => "s1",  // Cайт (устанавливается в случае многосайтовой версии, когда DOCUMENT_ROOT у сайтов разный)
			"START_FROM" => "0",  // Номер пункта, начиная с которого будет построена навигационная цепочка
		),
			false
		);?>
	</div>
	
	<?if(CSite::InDir('/index.php')):?>
				<?
				$cityFields = \GbStorage::get('city');				
				$GLOBALS['answersofficialfilter'] = array('UF_REVIEW_REF.UF_CITY_ID' => $cityFields['ID']);				
				?>
				<?$APPLICATION->IncludeComponent("exinew:answersofficial", "", Array(
						"COUNT"=>10,
                        "HB_ID"=>6,
                        "DETAIL_URL" => "/org/#city#/#UF_ID#",
						"FILTER_NAME"=>"answersofficialfilter",
						"CACHE_TIME"=>3600,
						"CACHE_TYPE"=>"Y",
						"CACHE_ENABLED"=>"N",
					),
					false,
					["HIDE_ICONS"=>"Y"]
				);?>
	<?endif;?>	
	
        <div class="row">
            <div class="col-lg-3 col-md-12">
                <aside class="widget-area">

                    <?
                    $is404 = defined('ERROR_404_2') && ERROR_404_2 === 'Y';
                    if(!$is404)
                    $APPLICATION->IncludeComponent("bitrix:main.include","",Array(
                            "AREA_FILE_SHOW" => "sect",
                            "AREA_FILE_SUFFIX" => "leftblock",
                            "AREA_FILE_RECURSIVE" => "Y",
                            "EDIT_TEMPLATE" => ""
                        )
                    );?>
                </aside>
            </div>

            <div class="col-lg-6 col-md-12">
                <div class="news-feed-area <?=\PHelp::curFolder()?>">
