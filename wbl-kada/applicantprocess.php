<?php
include('crssession.php');
if (!session_id()) {
    session_start();
}

include('dbconnect.php');

// Retrieve data from form
$sNo = isset($_POST['sNo']) ? $_POST['sNo'] : '';
$aName = isset($_POST['aName']) ? $_POST['aName'] : '';
$aIC = isset($_POST['aIC']) ? $_POST['aIC'] : '';
$aPF = isset($_POST['aPF']) ? $_POST['aPF'] : '';
$aStreet = isset($_POST['aStreet']) ? $_POST['aStreet'] : '';
$aPostcode = isset($_POST['aPostcode']) ? $_POST['aPostcode'] : '';
$aCity = isset($_POST['aCity']) ? $_POST['aCity'] : '';
$aState = isset($_POST['aState']) ? $_POST['aState'] : '';
$aGender = isset($_POST['aGender']) ? $_POST['aGender'] : '';
$aReligion = isset($_POST['aReligion']) ? $_POST['aReligion'] : '';
$aRace = isset($_POST['aRace']) ? $_POST['aRace'] : '';
$aPosition = isset($_POST['aPosition']) ? $_POST['aPosition'] : '';
$oStreet = isset($_POST['oStreet']) ? $_POST['oStreet'] : '';
$oPostcode = isset($_POST['oPostcode']) ? $_POST['oPostcode'] : '';
$oCity = isset($_POST['oCity']) ? $_POST['oCity'] : '';
$aPhoneNo = isset($_POST['aPhoneNo']) ? $_POST['aPhoneNo'] : '';
$aDOB = isset($_POST['aDOB']) ? $_POST['aDOB'] : '';
$aAge = isset($_POST['aAge']) ? $_POST['aAge'] : '';
$maritalStat = isset($_POST['maritalStat']) ? $_POST['maritalStat'] : '';
$aGrade = isset($_POST['aGrade']) ? $_POST['aGrade'] : '';
$oFax = isset($_POST['oFax']) ? $_POST['oFax'] : '';
$aPhoneHome = isset($_POST['aPhoneHome']) ? $_POST['aPhoneHome'] : '';
$aSalary = isset($_POST['aSalary']) ? $_POST['aSalary'] : '';
$femail = $_SESSION['email'] ;


// File upload directory
$uploadDir = 'uploads/';

// Ensure the uploads directory exists and is writable
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0777, true);
}

// Initialize variables for file paths
$photoPath = $salaryStatementPath = '';

// Validate and handle photo upload
// Validate and handle photo upload
if (isset($_FILES['photo']) && $_FILES['photo']['error'] === UPLOAD_ERR_OK) {
    $photo = $_FILES['photo'];
    $allowedTypes = ['image/jpeg', 'image/png'];
    
    if (in_array($photo['type'], $allowedTypes)) {
        $photoExt = pathinfo($photo['name'], PATHINFO_EXTENSION);
        $photoPath = $uploadDir . 'photo_' . uniqid() . '.' . $photoExt;
        if (!move_uploaded_file($photo['tmp_name'], $photoPath)) {
            die("Error uploading photo. Please try again.");
        }
    } else {
        die("Photo must be in JPG or PNG format.");
    }
}


// Validate and handle salary statement upload
if (isset($_FILES['salaryStatement'])) {
    $salaryStatement = $_FILES['salaryStatement'];
    if ($salaryStatement['type'] == 'application/pdf') {
        $salaryStatementPath = $uploadDir . 'salary_' . uniqid() . '.pdf';
        if (!move_uploaded_file($salaryStatement['tmp_name'], $salaryStatementPath)) {
            die("Error uploading salary statement. Please try again.");
        }
    } else {
        die("Salary statement must be in PDF format.");
    }
}

// Insert into database
$sql = "INSERT INTO applicant (staffNo, applicantName, applicantIC, applicantPF, applicantStreet, applicantPostcode, applicantCity, applicantState, applicantGender, applicantReligion, applicantRace, applicantPosition, officeStreet, officePostcode, officeCity, applicantPhoneNumber, applicantDOB, applicantAge, maritalStatus, applicantGrade, officeFax, applicantPhoneHome, applicantSalary, email, photo, salaryStatement) 
VALUES ('$sNo', '$aName', '$aIC', '$aPF', '$aStreet', '$aPostcode', '$aCity', '$aState', '$aGender', '$aReligion', '$aRace', '$aPosition', '$oStreet', '$oPostcode', '$oCity', '$aPhoneNo', '$aDOB', '$aAge', '$maritalStat', '$aGrade', '$oFax', '$aPhoneHome', '$aSalary', '$femail', '$photoPath', '$salaryStatementPath')";

if (mysqli_query($con, $sql)) {
    $_SESSION['staffNo'] = $sNo;
     $_SESSION['applicantName'] = $aName;
        $_SESSION['applicantIC'] = $aIC;
        $_SESSION['applicantDOB'] = $aDOB;
        $_SESSION['applicantAge'] = $aAge;
        $_SESSION['applicantStreet'] = $aStreet;
        $_SESSION['applicantPostcode'] = $aPostcode;
        $_SESSION['applicantGender'] = $aGender;
        $_SESSION['applicantReligion'] = $aReligion;
        $_SESSION['applicantRace'] = $aRace;
        $_SESSION['applicantPF'] = $aPF;
        $_SESSION['applicantPosition'] = $aPosition;
        $_SESSION['officeStreet'] = $oStreet;
        $_SESSION['officePostcode'] = $oPostcode;
        $_SESSION['applicantPhoneNumber'] = $aPhoneNo;
    header('Location: family.php');
    exit;
} else {
    echo "Error: " . mysqli_error($con);
}
?>
