<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

/**
 * @var CMain $APPLICATION
 */

$frame = $this->createFrame()->begin();
$APPLICATION->ShowProperty("HEADER");
$frame->beginStub();
$frame->end();