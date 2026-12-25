<?php
require '../config/db.php';
session_destroy();
redirect("/gatepass/index.php");