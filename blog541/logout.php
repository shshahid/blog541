<?php
require 'config/constants.php';

// destroy all sesssions, redirect to home
session_destroy();
header('location: ' . ROOT_URL);
die();