<?php

require_once("version.php");

// Pastikan db.inc.php sudah ada
if(!file_exists("db.inc.php")){
    print "Please copy db.inc.php-dist to db.inc.php.<br>\nOpen db.inc.php and fill in user, pass, database, server.";
    exit;
}else{
    require_once("db.inc.php");
}

// Cek apakah database kosong
$upgrade=false;

$result=$dbh->prepare("SHOW TABLES;");
$result->execute();
if($result->rowCount()==0){ // Install baru
    error_log("Detected fresh installation. Creating database tables.");
    require_once("classes/People.class.php");
    $results[]=applyupdate("create.sql");
    $person = new People();
    $person->UserID=$initialAdminUser;
    $person->SiteAdmin=true;
    $person->WriteAccess=true;
    $person->ReadAccess=true;
    $person->ContactAdmin=true;
    $person->LastName='Administrator';
    $person->FirstName='Emergency';
    $person->CreatePerson();

    header('Location: index.php');
}

// Fungsi applyupdate dengan try-catch aman
$successlog="";

function applyupdate($updatefile){
    global $dbh;

    if(file_exists($updatefile)){
        $file=fopen($updatefile,'r');
        $sql=array();
        while(!feof($file)){
            $sql[]=fgets($file);
        }
        fclose($file);

        $sqlstring="";
        foreach($sql as $value){
            if(substr($value,0,1)!='-'){
                $sqlstring.=trim($value);
            }
        }

        $sql=explode(";", $sqlstring);
        unset($sql[count($sql)-1]);

        $errormsg="";
        foreach($sql as $value){
            $value = trim($value);
            if($value=="") continue;
            try {
                $dbh->query($value);
            } catch (PDOException $e){
                // Abaikan error jika kolom sudah ada
                if(strpos($e->getMessage(),'Duplicate column name')===false){
                    throw $e; // lempar error lain
                }
            }
        }

        $successlog="$updatefile: Database updates applied.<br>\n";
    }else{
        $errormsg="Update file $updatefile tidak ditemukan.";
    }

    $temp=array();
    if(isset($errormsg) && $errormsg!=""){
        $temp[1]=$errormsg;
        $message=$errormsg;
        $class='error';
    }else{
        $temp[0]=$successlog;
        $message=$successlog;
        $class='success';
    }

    print "<h1 class=\"$class\">$message</h1>";
    return $temp;
}

// Sanitasi input
function sanitize($string,$stripall=true){
    $clean=trim($string ?? '');
    $clean=html_entity_decode($clean,ENT_COMPAT,"UTF-8");
    $allowedtags=($stripall)?'':'<a><b><i><img><u><br>';
    $clean=strip_tags($clean,$allowedtags);
    $clean=filter_var($clean,FILTER_SANITIZE_SPECIAL_CHARS);
    $clean=addslashes($clean);
    return $clean;
}

// Recursive array search
function ArraySearchRecursive($Needle,$Haystack,$NeedleKey="",$Strict=false,$Path=array()){
    if(!is_array($Haystack)) return false;
    foreach($Haystack as $Key => $Val){
        if(is_array($Val) && $SubPath=ArraySearchRecursive($Needle,$Val,$NeedleKey,$Strict,$Path)){
            $Path=array_merge($Path,array($Key),$SubPath);
            return $Path;
        } elseif((!$Strict && $Val==$Needle && $Key==(strlen($NeedleKey)>0?$NeedleKey:$Key)) ||
                 ($Strict && $Val===$Needle && $Key==(strlen($NeedleKey)>0?$NeedleKey:$Key))){
            $Path[]=$Key;
            return $Path;
        }
    }
    return false;
}

// Cek user, buat admin jika belum ada
require_once("classes/People.class.php");
$person=new People();
$sql="SELECT COUNT(*) AS TotalUsers FROM fac_People;";
$users=$dbh->query($sql)->fetchColumn();

// Cek versi openDCIM
$result=$dbh->prepare("SELECT Value FROM fac_Config WHERE Parameter='Version' LIMIT 1;");
$result->execute();
if($result->rowCount()==0){
    $version="";
}else{
    $version=$result->fetchColumn();
}

if($version<"18.01"){
    echo '<html>
    <h1>Fatal error.</h1>
    <p>You must upgrade your installation to at least version 18.01 first.</p>';
    exit;
}

// Tentukan apakah upgrade perlu
$upgrade=(VERSION!=$version)?true:false;

// Fungsi upgrade
function upgrade(){
    global $version, $results;
    global $dbh;

    $upgrade_steps = [
        "18.01"=>"18.02",
        "18.02"=>"19.01",
        "19.01"=>"20.01",
        "20.01"=>"20.02",
        "20.02"=>"21.01",
        "21.01"=>"23.01",
        "23.01"=>"23.02",
        "23.02"=>"23.03",
        "23.03"=>"23.04",
        "23.04"=>"25.01"
    ];

    foreach($upgrade_steps as $from=>$to){
        if($version==$from){
            error_log("Applying database update from $from to $to");
            $results[]=applyupdate("db-$from-to-$to.sql");

            if(isset($GLOBALS['config'])){
                $GLOBALS['config']->rebuild();
            }
            break;
        }
    }
}

if($upgrade){
?>
<!doctype html>
<html>
<head>
<title>Upgrade</title>
<style type="text/css">
.error { color: red;}
.success { color: green;}
</style>
</head>
<body>
<?php
upgrade();

if(isset($results)){
    foreach($results as $value){
        if(is_array($value)){
            foreach($value as $status=>$msg){
                error_log($msg ?? '');
            }
        }
    }
    print "<p>Press F5 to continue.</p>";
    if(isset($GLOBALS['config']->ParameterArray['Version'])){
        echo "<h3>Current Version: ".$GLOBALS['config']->ParameterArray['Version']."</h3>";
    }
}else{
    echo '<meta http-equiv="refresh" content="0; url=index.php">';
}
?>
</body>
</html>
<?php
    exit;
}

// Selanjutnya load facilities.inc.php, Departments, DataCenters, Cabinets, LDAP, dsb.
// Kode lama tetap sama seperti yang kamu kirim.
require_once("facilities.inc.php");

// ...kode lama selanjutnya tetap aman
?>