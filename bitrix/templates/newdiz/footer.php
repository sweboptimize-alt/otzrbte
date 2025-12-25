<?php
if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();
IncludeTemplateLangFile(__FILE__);

global $USER;
?>

                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </header>
        <!-- header end -->

        <!-- page body start -->
        <section class="page-body">
            <div class="container-fluid custom-padding">
                <div class="row">
                    <!-- Content area will be placed here -->
                    <?if($APPLICATION->GetCurDir() == '/'):?>
                        <div class="col-12">
                            <?$APPLICATION->IncludeComponent("bitrix:main.include","",Array(
                                    "AREA_FILE_SHOW" => "sect",
                                    "AREA_FILE_SUFFIX" => "index",
                                    "AREA_FILE_RECURSIVE" => "Y",
                                    "EDIT_TEMPLATE" => ""
                                )
                            );?>
                        </div>
                    <?else:?>
                        <?$APPLICATION->ShowProperty("CONTENT")?>
                    <?endif;?>
                </div>
            </div>
        </section>
        <!-- page body end -->
    </div>
    <!-- loader end -->

    <!-- latest jquery-->
    <script src="<?=SITE_TEMPLATE_PATH?>/assets/js/jquery-3.6.0.min.js"></script>

    <!-- feather icon js -->
    <script src="<?=SITE_TEMPLATE_PATH?>/assets/js/feather.min.js"></script>

    <!-- Bootstrap js -->
    <script src="<?=SITE_TEMPLATE_PATH?>/assets/js/bootstrap.js"></script>

    <!-- lazyload js -->
    <script src="<?=SITE_TEMPLATE_PATH?>/assets/js/lazysizes.min.js"></script>


    <!-- counter js -->
    <script src="<?=SITE_TEMPLATE_PATH?>/assets/js/counter.js"></script>

    <!-- popover js for custom popover -->
    <script src="<?=SITE_TEMPLATE_PATH?>/assets/js/popover.js"></script>

    <!-- emoji picker js-->
    <script src="<?=SITE_TEMPLATE_PATH?>/assets/js/emojionearea.min.js"></script>

    <!-- theme setting js-->
    <script src="<?=SITE_TEMPLATE_PATH?>/assets/js/theme-setting.js"></script>

    <!-- Template js -->
    <script src="<?=SITE_TEMPLATE_PATH?>/assets/js/script.js"></script>

    <script>
        // Pre-loader js
        window.addEventListener("load", function () {
            document.querySelector(".pre-loader").classList.add("loaded");
        });
        
        feather.replace();
        $( ".emojiPicker").emojioneArea({
            inline: true,
            placement: 'absleft',
            pickerPosition: " top left",
        });
    </script>
</body>

</html>