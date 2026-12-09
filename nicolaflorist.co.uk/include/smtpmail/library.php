<?php
//error_reporting(0);
//const SMTP_HOST = "n3plcpnl0072.prod.ams3.secureserver.net"; //Hostname of the mail server
//const SMTP_PORT = "25"; //Port of the SMTP like to be 25, 80, 465 or 587
//const SMTP_UNAME = "weborders@nicolaflorist.co.uk"; //Username for SMTP authentication any valid email created in your domain
//const SMTP_PWORD = "Cntgb005*"; //Password for SMTP authentication

/*error_reporting(0);
const SMTP_HOST = "n3plcpnl0072.prod.ams3.secureserver.net"; //Hostname of the mail server
const SMTP_PORT = "587"; //Port of the SMTP like to be 25, 80, 465 or 587
const SMTP_UNAME = "orders@nicolaflorist.co.uk"; //Username for SMTP authentication any valid email created in your domain
const SMTP_PWORD = "33ChurchStreet*"; //Password for SMTP authentication

//password smtp
//error_reporting(0);
const ADMIN_SMTP_HOST = "n3plcpnl0072.prod.ams3.secureserver.net"; //Hostname of the mail server
const ADMIN_SMTP_PORT = "587"; //Port of the SMTP like to be 25, 80, 465 or 587
const ADMIN_SMTP_UNAME = "orders@nicolaflorist.co.uk"; //Username for SMTP authentication any valid email created in your domain
const ADMIN_SMTP_PWORD = "33ChurchStreet*"; //Password for SMTP authentication
*/

 
error_reporting(0);
define("SMTP_HOST", "localhost"); //Hostname of the mail server
define("SMTP_PORT", "25"); //Port of the SMTP like to be 25, 80, 465 or 587
define("SMTP_UNAME", "orders@nicolaflorist.co.uk"); //Username for SMTP authentication any valid email created in your domain
define("SMTP_PWORD", "33ChurchStreet*"); //Password for SMTP authentication

//password smtp
//error_reporting(0);
define("ADMIN_SMTP_HOST", "localhost"); //Hostname of the mail server
define("ADMIN_SMTP_PORT", "25"); //Port of the SMTP like to be 25, 80, 465 or 587
define("ADMIN_SMTP_UNAME", "orders@nicolaflorist.co.uk"); //Username for SMTP authentication any valid email created in your domain
define("ADMIN_SMTP_PWORD", "33ChurchStreet*"); //Password for SMTP authentication