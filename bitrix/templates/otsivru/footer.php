<?use Bitrix\Main\Page\Asset;?>

<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
IncludeTemplateLangFile(__FILE__);

global $USER;
?>

</div>

</div>

<div class="col-lg-3 col-md-12">
    <aside class="widget-area">

        <?$APPLICATION->IncludeComponent("bitrix:main.include","",Array(
                "AREA_FILE_SHOW" => "sect",
                "AREA_FILE_SUFFIX" => "rightblock",
                "AREA_FILE_RECURSIVE" => "Y",
                "EDIT_TEMPLATE" => ""
            )
        );?>

        <?
        //---------------------------------------------------------------
        // Блок с рекламой!
        //----------------------------------------------------------------
        ?>
		<?
		$container = \Bitrix\Otzivi\container\Container::getInstance();
		$isbannerView = $container->get('isbannerView');
		
		if(!CSite::InDir('/org/')) {
			$isbannerView = 100;
		}
		?>
		<?if($isbannerView && $isbannerView>3):?>
        <div class="widget widget-birthday">
            <?$APPLICATION->IncludeComponent("bitrix:main.include", ".default", array(
                "AREA_FILE_SHOW" => "file",
                "PATH" => "/include/block_yandex_right.php",
                "EDIT_TEMPLATE" => ""
            ),
                false
            );?>
        </div>
		<?endif;?>		
    </aside>
	
	        <?if($isbannerView && $isbannerView>5):?>
			<div class="adblock-1"><?echo COption::GetOptionString("otzivi", "banner_fly");?></div>
		<?endif;?>

</div>
</div>
</div>
<!-- End Content Page Box Area -->
</div>

<!-- End Main Content Wrapper Area -->

<div class="container"><?echo COption::GetOptionString("otzivi", "banner_under_footer");?></div>

<footer>
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-2"><img src="<?=SITE_TEMPLATE_PATH?>/images/logo/logo.svg" style="width: 80%;"></div>
            <div class="col-md-3">
                <ul class="nav flex-column">
                    <a class="nav-link" href="/org/search/">Найти компанию</a>
                    <a class="nav-link" href="/org/create/">Добавить компанию</a>
                    <a class="nav-link" href="/write/">Написать отзыв</a>
                    <a class="nav-link" href="/personal/">Личный кабинет</a>
                </ul>
            </div>
            <div class="col-md-3">
                <ul class="nav flex-column">
                    <a class="nav-link" href="/about/">О проекте</a>
                    <a class="nav-link" href="/contacts/">Поддержка пользователей</a>
                    <a class="nav-link" href="/contacts/">Реклама на сайте</a>
                    <a class="nav-link" href="/blog/">Блог</a>
                    <a class="nav-link" href="/news/">Новости</a>



                </ul>
            </div>
            <div class="col-md-3">
                <ul class="nav flex-column">
                <?if ($USER->IsAuthorized()):?>
                    <a class="nav-link" href="/personal/">Профиль
                    <a class="nav-link" href="/personal/reviews/">Мои отзывы</a>
                    <a class="nav-link" href="/org/watch/">Компании, которые я отслеживаю</a>
                    <a class="nav-link" href="/personal/compani_list/">Компании, где я представитель</a>
                <?else:?>
                        <a class="nav-link" href="/login/">Войти</a>
                <?endif;?>
                </ul>
            </div>
        </div>
    </div>
</footer>

<div class="termsofuse text-center small">По вопросам работы сайта пишите на <a href="mailto:info@otsiv.ru">info@otsiv.ru</a>. <a target="_blank" href="/polzovatelskoe-soglashenie/">Пользовательское соглашение и политика обработки персональных данных.</a></div>






<!-- End Copyright Area -->

<!-- Start Go Top Area -->
<div class="go-top">
    <i class="ri-arrow-up-line"></i>
</div>
<!-- End Go Top Area -->

<div id="myDropdown" data-ots-toggle="myDropdown" class="dropdown-content">
    <?$APPLICATION->IncludeComponent("bitrix:main.include", ".default", array(
        "AREA_FILE_SHOW" => "file",
        "PATH" => "/include/select_city_menu.php",
        "EDIT_TEMPLATE" => ""
    ),
        false
    );?>
</div>


  <div class="cookie_notice">
    Мы используем файлы cookie, продолжая просмотр страниц нашего сайта, вы принимаете условия его использования. <a href="/polzovatelskoe-soglashenie/" target="_blank">Соглашение об использовании</a>.
    <div>
        <a class="cookie_btn" id="cookie_close" href="#close">OK</a>
    </div>
</div>
  
  
  
<script>
// функция возвращает cookie с именем name, если есть, если нет, то undefined    
function getCookie(name) {
    let matches = document.cookie.match(new RegExp(
    "(?:^|; )" + name.replace(/([\.$?*|{}\(\)\[\]\\\/\+^])/g, '\\$1') + "=([^;]*)"
    ));
    return matches ? decodeURIComponent(matches[1]) : undefined;
}
let cookiecook = getCookie("cookiecook"),
cookiewin = document.getElementsByClassName('cookie_notice')[0];    
// проверяем, есть ли у нас cookie, с которой мы не показываем окно и если нет, запускаем показ
if (cookiecook != "no") {
    // показываем    
    cookiewin.style.display="block"; 
    // закрываем по клику
    document.getElementById("cookie_close").addEventListener("click", function(){
        cookiewin.style.display="none";    
        // записываем cookie на 1 день, с которой мы не показываем окно
        let date = new Date;
        date.setDate(date.getDate() + 1);    
        document.cookie = "cookiecook=no; path=/; expires=" + date.toUTCString();               
    });
}

</script>



<?php
/*
 * Окно подтвеждения компании
 */
?>
<!-- Modal -->
<div class="modal fade" id="conformcompany" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Вы представитель компании?</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="question-block">
                    <p>Если вы руководитель или представляете компанию «<span class="comp_name"></span>», вы можете привязать компанию к вашему профилю, чтобы получать уведомления, редактировать контакты, официально отвечать на отзывы.</p>
                    <p>Вы желаете привязать эту компанию к своему профилю?</p>
                    <div class="text-center">
                        <button class="btn btn-primary sendconform" type="button">Да</button>

                        <?/*
                        /
                        <button class="btn btn-secondary" type="button" data-bs-dismiss="modal">Нет</button>
                        */?>
                    </div>
                </div>
                <div class="mess-block" style="display: none;">
                    <div class="alert alert-danger" role="alert" style="display: none;"></div>
                    <div class="alert alert-success" role="alert" style="display: none;">
                        Компания “<span class="comp_name"></span>” успешно привязана!
                        <div class="text-center">
                            <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Ok</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal -->
<div class="modal fade" id="webkammodal" tabindex="-1" aria-labelledby="webkammodalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="webkammodalLabel">Сделать снимок</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        	<div id="kam-snaps">
				<video id="video" class="video" autoplay muted playsinline>Video stream not available.</video>
				<?/* Сделать пробный снимок */?>
				<?/*				
				<button id="takephoto">Сделать снимок</button>
				*/?>
			</div>
      </div>
      <div class="modal-footer">
	    <button type="button" id="createphoto" class="btn btn-primary">Добавить</button>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Закрыть</button>
      </div>
    </div>
  </div>
</div>

<!-- Modal -->
<div class="modal fade" id="sharemodal" tabindex="-1" aria-labelledby="sharemodalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="sharemodalLabel">Поделиться</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        	<div class="ya-share2" data-copy="first" data-services="vkontakte,facebook,odnoklassniki,viber,whatsapp,skype,telegram"></div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Закрыть</button>
      </div>
    </div>
  </div>
</div>

<!-- Modal -->
<div class="modal fade" id="messagemodal" tabindex="-1" aria-labelledby="messagemodalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="sharemodalLabel">Сообщение</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
           
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Закрыть</button>
      </div>
    </div>
  </div>
</div>


<!-- Modal -->
<div class="modal fade" id="complainmodal" tabindex="-1" aria-labelledby="complainmodalLabel" aria-hidden="true">
  <div class="modal-dialog">	
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="complainmodalLabel">Пожаловаться</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
			<form name="complainform" method="post" enctype="multipart/form-data">
			<div class="h5">Какая причина жалобы?</div>
			<?$question=[
						['TITLE'=>'Персональные данные','VALUE'=>'Персональные данные'],
						['TITLE'=>'Заказной отзыв, фейк','VALUE'=>'Заказной отзыв, фейк'],
						['TITLE'=>'Отзыв о другой компании','VALUE'=>'Отзыв о другой компании'],
						['TITLE'=>'Не полезный, спам','VALUE'=>'Не полезный, спам'],
						];?>
			<?foreach($question as $one):?>
        	<div class="form-check">
			  <input class="form-check-input" name="question[]" type="checkbox" value="<?=$one['VALUE']?>">
			  <label class="form-check-label" for="flexCheckDefault"><?=$one['TITLE']?></label>
			</div>
			<?endforeach;?>
			
			<button type="submit" class="btn btn-primary">Отправить</button>
			<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Закрыть</button>			
			</form>
						
			<div id="successfulblock" style="display:none;">
					<div class="alert alert-success" role="alert">Спасибо! Ваша жалоба принята.</div>
					<button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Закрыть</button>
			</div>
      </div>
    </div>
  </div>
</div>


<?/*
\GbStorage::get("showmodale")
\bitrix\templates\otsivru\components\exinew\AddhlblockDefault.add\.default\template.php
*/?>
<?if(\GbStorage::get("showmodale") == "Y"):?>
<!-- Modal -->

<?/*
<div class="modal fade" id="reviewpublished" tabindex="-1" aria-labelledby="reviewpublishedLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="reviewpublishedLabel">Отзыв опубликован!</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        	<p>Спасибо, что делаете бизнес лучше и честнее!</p>
			<p>Вы сможете поднять отзыв и сделать его заметнее, если пополните счёт аккаунта.</p>
      </div>
      <div class="modal-footer">
	    <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Нет, спасибо</button>
        <button type="button" class="btn btn-secondary">Поднять отзыв</button>
      </div>
    </div>
  </div>
</div>
*/?>
    <div class="modal fade" id="reviewpublished" tabindex="-1" aria-labelledby="reviewpublishedLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="reviewpublishedLabel">Отзыв опубликован!</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p>Спасибо, что делаете бизнес лучше и честнее!</p>

                    <?
                    $c = \GbStorage::get('city');
                    ?>
                    <div class="text-center"><a class="btn btn-primary" href="/rew/<?=$c['UF_CODE']?>/<?=\GbStorage::get("review")?>/">Посмотреть отзыв</a></div>
                </div>

            </div>
        </div>
    </div>

<script>
BX.ready(function(){
	var myModalEl = document.querySelector('#reviewpublished');
	var modal = bootstrap.Modal.getOrCreateInstance(myModalEl);
	modal.show();
});
</script>
<?endif;?>


<div class="modal fade" id="reviewpublished_2" tabindex="-1" aria-labelledby="reviewpublishedLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="reviewpublishedLabel">Отзыв опубликован!</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Спасибо, что делаете бизнес лучше и честнее!</p>

                <?
                $c = \GbStorage::get('city');
                ?>
                <div class="text-center"><a id="detalinewreview" class="btn btn-primary" href="">Посмотреть отзыв</a></div>
            </div>

        </div>
    </div>
</div>


<?if ($USER->IsAuthorized()):?>
<!-- Modal -->
<div class="modal fade" id="raisereviewModal" tabindex="-1" aria-labelledby="raisereviewModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="raisereviewModalLabel">Поднять отзыв</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        	<form method="post" action="/ajax/user/controller/base.php" enctype="multipart/form-data">
			<p>С вашего счёта спишется 4 монеты.</p>
			<input type="hidden" name="action" value="raise">
			<input type="hidden" name="reviewid" value="0">
			<button type="button" class="btn btn-primary" data-bs-dismiss="modal">Отмена</button>
			<button type="submit" class="btn btn-secondary">Поднять отзыв - 4 монеты</button>			
			</form>
      </div>
    </div>
  </div>
</div>
<script>
BX.ready(function(){
	var myModalEl = document.querySelector('#raisereviewModal');
	var modal = bootstrap.Modal.getOrCreateInstance(myModalEl);
	const form = BX.findChild(myModalEl, {tag: 'form'}, true);
	const action = form.getAttribute('action');

	if (!action) throw "form action  not found!";

	const showMessage = function (node,mess,style){
			var shrpicture;
			var button = BX.findChild(node, {attribute: {type:'submit'}}, true);
			if (button) {
				let r = (Math.random() + 1).toString(36).substring(7);
				shrpicture = BX.create('div', {
					attrs: {id: 'id' + r},
					html: '<div class="alert '+style+'" role="alert">'+mess+'</div>'
				});
				//BX.prepend(shrpicture, button);
				button.parentNode.insertBefore(shrpicture, button);
			}

			setTimeout(function(){
				if (shrpicture)
					BX.remove(shrpicture);
			},4000);
	}

        BX.bind(form, 'submit',function(event){
            var form = event.target;
            var formData = new FormData(form);

			BX.ajax({
                url: action,
                data: formData,
				//processData: false,
				preparePost: false,
                method: 'POST',
                dataType: 'json',
                timeout: 30,
                start: true,
                cache: false,
				onsuccess:function(response) {
					if (response.error){
						if (!response.requiredFieldCode)
								showMessage (form,response.error,"alert-danger");
						if (response.requiredFieldCode)
								showMessage (form,response.error+' ' + response.requiredField,"alert-danger");
						return;
					}

					showMessage (form,"Выполнено!","alert-success");
					if (response.data.length > 0){
                        setTimeout(function(){location.reload()},1000);
					}
                },
				onfailure: function (response) {
                    console.log(response);
                    let errors = response.errors;
                    //alertModalObj.showError(errors[1].message);
                }
            });


            event.stopPropagation();
            event.preventDefault();
            return false;
        });

	myModalEl.addEventListener('hidden.bs.modal', function (event) {
			form.elements.namedItem("reviewid").value = 0;
	})
});
</script>
<?endif;?>

<!-- Links of JS files -->
<?php
Asset::getInstance()->addJs(SITE_TEMPLATE_PATH."/assets/js/utils.js");
Asset::getInstance()->addJs(SITE_TEMPLATE_PATH."/assets/loading/loading.js");
Asset::getInstance()->addJs(SITE_TEMPLATE_PATH."/assets/js/jquery.min.js");
Asset::getInstance()->addJs(SITE_TEMPLATE_PATH."/assets/js/otsiv/favarite.js");
Asset::getInstance()->addJs(SITE_TEMPLATE_PATH."/assets/js/loader.js");
Asset::getInstance()->addJs(SITE_TEMPLATE_PATH."/assets/js/bootstrap.bundle.min.js");
Asset::getInstance()->addJs(SITE_TEMPLATE_PATH."/js/bootstrap-fileupload.js");
Asset::getInstance()->addJs(SITE_TEMPLATE_PATH."/assets/js/jquery.magnific-popup.min.js");
Asset::getInstance()->addJs(SITE_TEMPLATE_PATH."/assets/js/jquery-ui.min.js");
Asset::getInstance()->addJs(SITE_TEMPLATE_PATH."/js/autocomplete_search.js");
Asset::getInstance()->addJs(SITE_TEMPLATE_PATH."/assets/js/simplebar.min.js");
Asset::getInstance()->addJs(SITE_TEMPLATE_PATH."/assets/js/metismenu.min.js");
Asset::getInstance()->addJs(SITE_TEMPLATE_PATH."/assets/js/owl.carousel.min.js");
Asset::getInstance()->addJs(SITE_TEMPLATE_PATH."/assets/js/wow.min.js");
Asset::getInstance()->addJs(SITE_TEMPLATE_PATH."/assets/js/main.js");
Asset::getInstance()->addJs(SITE_TEMPLATE_PATH."/assets/js/otsiv/city.js");
Asset::getInstance()->addJs(SITE_TEMPLATE_PATH."/assets/js/otsiv/dropbtn.js");
Asset::getInstance()->addJs(SITE_TEMPLATE_PATH."/assets/js/otsiv/dropbtn2.js");
Asset::getInstance()->addJs(SITE_TEMPLATE_PATH."/assets/js/otsiv/last_reviews.js");
Asset::getInstance()->addJs(SITE_TEMPLATE_PATH."/assets/js/otsiv/subscribe.js");
Asset::getInstance()->addJs(SITE_TEMPLATE_PATH."/assets/js/otsiv/webkam.js");
Asset::getInstance()->addJs(SITE_TEMPLATE_PATH."/assets/js/otsiv/complainmodal.js");
Asset::getInstance()->addJs(SITE_TEMPLATE_PATH."/assets/js/magnific-popup-master/jquery.magnific-popup.min.js");
Asset::getInstance()->addJs(SITE_TEMPLATE_PATH."/assets/js/otsiv/otsiv.js");
?>
<?\Bitrix\Main\Page\Asset::getInstance()->addJs(SITE_TEMPLATE_PATH."/assets/js/otsiv/vue.global.js");?>
<?\Bitrix\Main\Page\Asset::getInstance()->addJs(SITE_TEMPLATE_PATH."/assets/js/otsiv/reviewcomments.js");?>

<script async src="https://www.google.com/recaptcha/api.js"></script>

<?/*
<script>

	var startCapcha = function(){
		setTimeout(function(){			
			  if(grecaptcha) {
				console.log(grecaptcha);	
			  // If reCAPTCHA is still loading, grecaptcha will be undefined.
			  grecaptcha.ready(function(){
				grecaptcha.render("recaptcha", {
				  sitekey: "6Lc_nXMfAAAAAIZ50c6CxGAO76ScbZa8jvgH_OdK"
				});
			  });
			  }else{
				  startCapcha();
			  }		  
		}, 100);
	}
	
	startCapcha();
	

</script>
*/?>

</body>
</html>