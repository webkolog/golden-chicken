<?php

/*
 * Golden Chicken Uploader
 * 
 * Version 1.0.0
 * 
 * Copyright (c) 2015 Ali Mantar (http://webkolog.net)
 * 
 * Licensed under the MIT license (http://mit-license.org/)
 * 
 */

include("Uploader.php");

class ImageUploader extends Uploader {

    public $maxWidth = 1024;
    public $maxHeight = 768;
    public $minWidth = 0;
    public $minHeight = 0;
    public $fileWidth = null;
    public $fileHeight = null;

    function __construct() {
        parent:: __construct();
    }

	private function checkFile() {
        $checkFileResult = parent::checkFile();
        if ($checkFileResult) {
            $types = array("image/gif", "image/jpeg", "image/pjpeg", "image/png", "image/x-png", "image/x-icon");
            if (!in_array($this->fileType, $types)) {
                array_push($this->$errorMessages, "You did not select an image file!");
            } else {
                list($this->fileWidth, $this->fileHeight) = getimagesize($this->file["tmp_name"]);
                if ($this->fileWidth > $this->maxWidth) {
                    array_push($this->$errorMessages, "File width is too large!");
                } else if ($this->fileWidth < $this->minWidth) {
                    array_push($this->$errorMessages, "File width is too small!");
                }
                if ($this->fileHeight > $this->maxHeight) {
                    array_push($this->$errorMessages, "File height is too large!");
                } else if ($this->fileHeight < $this->minHeight) {
                    array_push($this->$errorMessages, "File height is too small!");
                }
            }
            if ($this->$errorMessages) {
                return false;
            } else {
                return true;
            }
        } else {
            return false;
        }
    }

}
