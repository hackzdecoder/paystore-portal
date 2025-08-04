<?php

class IDController extends Database
{

    public function primary_ids() {

        $query_client_details = $this->connection->prepare(
            
            "SELECT clients.client_id,
                    clients.primary_id
    
            FROM clients
            
            WHERE clients.client_id = '". $_GET['client_id'] ."'"
        
        );
    
        $query_client_details->execute();
    
        $client_details = $query_client_details->fetch(PDO::FETCH_ASSOC);
    
        $primary_id = array(
            1 => 'Philippine Passport issued by Department of Foreign Affair (DFA)',
            2 => 'SSS ID or SSS UMID Card from  Social Security System (SSS)',
            3 => 'GSIS ID or GSIS UMID Card Government Service Insurance',
            4 => 'Driver`s Licensed from Land Transportation Office (LTO)',
            5 => 'PRC ID from Professional Regulatory Commission (PRC)',
            6 => 'OWWA ID Overseas Workers Welfare Administration (OWWA)',
            7 => 'iDOLE Card from Department of Labor & Employment (iDOLE)',
            8 => 'Voter`s ID from Commission on Elections (COMELEC)',
            9 => 'Voter`s Certification from the Officer of Election with Dry Seal',
            10 => 'Firearms Licensed from the Philippine National Police (PNP)',
            11 => 'Senior Citizen`s ID from Local Government Unit (LGU)',
            12 => 'Person`s with Disabilities (PWD) ID from Local Government Unit (LGU)',
            13 => 'National Bureau of Investigation (NBI)',
            14 => 'Alien Certification of Registration or Immigrant Certificate of Registration',
            15 => 'PhilHealth ID (digitalized PVC)',
            16 => 'Government Office and GOCC ID',
            17 => 'Integrated Bar of the Philippines ID',
            18 => 'School ID (for students) from the current School or University',
            19 => 'Current Valid ePassport (for Renewal of ePassport)',
            20 => 'For applicants based overseas, they may use  their host government issued IDs showing their Philippine citizenship',
        );

        if ($client_details['primary_id'] == 1) {

            ?>
                <option value="<?php echo $client_details['primary_id'] ?>"><?php echo $primary_id[$client_details['primary_id']] ?></option>
                <option value="2">SSS ID or SSS UMID Card from  Social Security System (SSS)</option>
                <option value="3">GSIS ID or GSIS UMID Card Government Service Insurance</option>
                <option value="4">Driver`s Licensed from Land Transportation Office (LTO)</option>
                <option value="5">PRC ID from Professional Regulatory Commission (PRC)</option>
                <option value="6">OWWA ID Overseas Workers Welfare Administration (OWWA)</option>
                <option value="7">iDOLE Card from Department of Labor & Employment (iDOLE)</option>
                <option value="8">Voter`s ID from Commission on Elections (COMELEC)</option>
                <option value="9">Voter`s Certification from the Officer of Election with Dry Seal</option>
                <option value="10">Firearms Licensed from the Philippine National Police (PNP)</option>
                <option value="11">Senior Citizen`s ID from Local Government Unit (LGU)</option>
                <option value="12">Person`s with Disabilities (PWD) ID from Local Government Unit (LGU)</option>
                <option value="13">National Bureau of Investigation (NBI)</option>
                <option value="14">Alien Certification of Registration or Immigrant Certificate of Registration</option>
                <option value="15">PhilHealth ID (digitalized PVC)</option>
                <option value="16">Government Office and GOCC ID</option>
                <option value="17">Integrated Bar of the Philippines ID</option>
                <option value="18">School ID (for students) from the current School or University</option>
                <option value="19">Current Valid ePassport (for Renewal of ePassport)</option>
                <option value="20">For applicants based overseas, they may use  their host government issued IDs showing their Philippine citizenship</option>
            
            <?php

        } else if ($client_details['primary_id'] == 2) {

            ?>
                <option value="<?php echo $client_details['primary_id'] ?>"><?php echo $primary_id[$client_details['primary_id']] ?></option>
                <option value="1">Philippine Passport issued by Department of Foreign Affair (DFA)</option>
                <option value="3">GSIS ID or GSIS UMID Card Government Service Insurance</option>
                <option value="4">Driver`s Licensed from Land Transportation Office (LTO)</option>
                <option value="5">PRC ID from Professional Regulatory Commission (PRC)</option>
                <option value="6">OWWA ID Overseas Workers Welfare Administration (OWWA)</option>
                <option value="7">iDOLE Card from Department of Labor & Employment (iDOLE)</option>
                <option value="8">Voter`s ID from Commission on Elections (COMELEC)</option>
                <option value="9">Voter`s Certification from the Officer of Election with Dry Seal</option>
                <option value="10">Firearms Licensed from the Philippine National Police (PNP)</option>
                <option value="11">Senior Citizen`s ID from Local Government Unit (LGU)</option>
                <option value="12">Person`s with Disabilities (PWD) ID from Local Government Unit (LGU)</option>
                <option value="13">National Bureau of Investigation (NBI)</option>
                <option value="14">Alien Certification of Registration or Immigrant Certificate of Registration</option>
                <option value="15">PhilHealth ID (digitalized PVC)</option>
                <option value="16">Government Office and GOCC ID</option>
                <option value="17">Integrated Bar of the Philippines ID</option>
                <option value="18">School ID (for students) from the current School or University</option>
                <option value="19">Current Valid ePassport (for Renewal of ePassport)</option>
                <option value="20">For applicants based overseas, they may use  their host government issued IDs showing their Philippine citizenship</option>
            
            <?php

        } else if ($client_details['primary_id'] == 3) {

            ?>
                <option value="<?php echo $client_details['primary_id'] ?>"><?php echo $primary_id[$client_details['primary_id']] ?></option>
                <option value="1">Philippine Passport issued by Department of Foreign Affair (DFA)</option>
                <option value="2">SSS ID or SSS UMID Card from  Social Security System (SSS)</option>
                <option value="4">Driver`s Licensed from Land Transportation Office (LTO)</option>
                <option value="5">PRC ID from Professional Regulatory Commission (PRC)</option>
                <option value="6">OWWA ID Overseas Workers Welfare Administration (OWWA)</option>
                <option value="7">iDOLE Card from Department of Labor & Employment (iDOLE)</option>
                <option value="8">Voter`s ID from Commission on Elections (COMELEC)</option>
                <option value="9">Voter`s Certification from the Officer of Election with Dry Seal</option>
                <option value="10">Firearms Licensed from the Philippine National Police (PNP)</option>
                <option value="11">Senior Citizen`s ID from Local Government Unit (LGU)</option>
                <option value="12">Person`s with Disabilities (PWD) ID from Local Government Unit (LGU)</option>
                <option value="13">National Bureau of Investigation (NBI)</option>
                <option value="14">Alien Certification of Registration or Immigrant Certificate of Registration</option>
                <option value="15">PhilHealth ID (digitalized PVC)</option>
                <option value="16">Government Office and GOCC ID</option>
                <option value="17">Integrated Bar of the Philippines ID</option>
                <option value="18">School ID (for students) from the current School or University</option>
                <option value="19">Current Valid ePassport (for Renewal of ePassport)</option>
                <option value="20">For applicants based overseas, they may use  their host government issued IDs showing their Philippine citizenship</option>
            
            <?php

        } else if ($client_details['primary_id'] == 4) {

            ?>
                <option value="<?php echo $client_details['primary_id'] ?>"><?php echo $primary_id[$client_details['primary_id']] ?></option>
                <option value="1">Philippine Passport issued by Department of Foreign Affair (DFA)</option>
                <option value="2">SSS ID or SSS UMID Card from  Social Security System (SSS)</option>
                <option value="3">GSIS ID or GSIS UMID Card Government Service Insurance</option>
                <option value="5">PRC ID from Professional Regulatory Commission (PRC)</option>
                <option value="6">OWWA ID Overseas Workers Welfare Administration (OWWA)</option>
                <option value="7">iDOLE Card from Department of Labor & Employment (iDOLE)</option>
                <option value="8">Voter`s ID from Commission on Elections (COMELEC)</option>
                <option value="9">Voter`s Certification from the Officer of Election with Dry Seal</option>
                <option value="10">Firearms Licensed from the Philippine National Police (PNP)</option>
                <option value="11">Senior Citizen`s ID from Local Government Unit (LGU)</option>
                <option value="12">Person`s with Disabilities (PWD) ID from Local Government Unit (LGU)</option>
                <option value="13">National Bureau of Investigation (NBI)</option>
                <option value="14">Alien Certification of Registration or Immigrant Certificate of Registration</option>
                <option value="15">PhilHealth ID (digitalized PVC)</option>
                <option value="16">Government Office and GOCC ID</option>
                <option value="17">Integrated Bar of the Philippines ID</option>
                <option value="18">School ID (for students) from the current School or University</option>
                <option value="19">Current Valid ePassport (for Renewal of ePassport)</option>
                <option value="20">For applicants based overseas, they may use  their host government issued IDs showing their Philippine citizenship</option>
            
            <?php

        } else if ($client_details['primary_id'] == 5) {

            ?>
                <option value="<?php echo $client_details['primary_id'] ?>"><?php echo $primary_id[$client_details['primary_id']] ?></option>
                <option value="1">Philippine Passport issued by Department of Foreign Affair (DFA)</option>
                <option value="2">SSS ID or SSS UMID Card from  Social Security System (SSS)</option>
                <option value="3">GSIS ID or GSIS UMID Card Government Service Insurance</option>
                <option value="4">Driver`s Licensed from Land Transportation Office (LTO)</option>
                <option value="5">PRC ID from Professional Regulatory Commission (PRC)</option>
                <option value="6">OWWA ID Overseas Workers Welfare Administration (OWWA)</option>
                <option value="7">iDOLE Card from Department of Labor & Employment (iDOLE)</option>
                <option value="8">Voter`s ID from Commission on Elections (COMELEC)</option>
                <option value="9">Voter`s Certification from the Officer of Election with Dry Seal</option>
                <option value="10">Firearms Licensed from the Philippine National Police (PNP)</option>
                <option value="11">Senior Citizen`s ID from Local Government Unit (LGU)</option>
                <option value="12">Person`s with Disabilities (PWD) ID from Local Government Unit (LGU)</option>
                <option value="13">National Bureau of Investigation (NBI)</option>
                <option value="14">Alien Certification of Registration or Immigrant Certificate of Registration</option>
                <option value="15">PhilHealth ID (digitalized PVC)</option>
                <option value="16">Government Office and GOCC ID</option>
                <option value="17">Integrated Bar of the Philippines ID</option>
                <option value="18">School ID (for students) from the current School or University</option>
                <option value="19">Current Valid ePassport (for Renewal of ePassport)</option>
                <option value="20">For applicants based overseas, they may use  their host government issued IDs showing their Philippine citizenship</option>
            
            <?php

        } else if ($client_details['primary_id'] == 6) {

            ?>
                <option value="<?php echo $client_details['primary_id'] ?>"><?php echo $primary_id[$client_details['primary_id']] ?></option>
                <option value="1">Philippine Passport issued by Department of Foreign Affair (DFA)</option>
                <option value="2">SSS ID or SSS UMID Card from  Social Security System (SSS)</option>
                <option value="3">GSIS ID or GSIS UMID Card Government Service Insurance</option>
                <option value="4">Driver`s Licensed from Land Transportation Office (LTO)</option>
                <option value="5">PRC ID from Professional Regulatory Commission (PRC)</option>
                <option value="7">iDOLE Card from Department of Labor & Employment (iDOLE)</option>
                <option value="8">Voter`s ID from Commission on Elections (COMELEC)</option>
                <option value="9">Voter`s Certification from the Officer of Election with Dry Seal</option>
                <option value="10">Firearms Licensed from the Philippine National Police (PNP)</option>
                <option value="11">Senior Citizen`s ID from Local Government Unit (LGU)</option>
                <option value="12">Person`s with Disabilities (PWD) ID from Local Government Unit (LGU)</option>
                <option value="13">National Bureau of Investigation (NBI)</option>
                <option value="14">Alien Certification of Registration or Immigrant Certificate of Registration</option>
                <option value="15">PhilHealth ID (digitalized PVC)</option>
                <option value="16">Government Office and GOCC ID</option>
                <option value="17">Integrated Bar of the Philippines ID</option>
                <option value="18">School ID (for students) from the current School or University</option>
                <option value="19">Current Valid ePassport (for Renewal of ePassport)</option>
                <option value="20">For applicants based overseas, they may use  their host government issued IDs showing their Philippine citizenship</option>
            
            <?php

        } else if ($client_details['primary_id'] == 7) {

            ?>
                <option value="<?php echo $client_details['primary_id'] ?>"><?php echo $primary_id[$client_details['primary_id']] ?></option>
                <option value="1">Philippine Passport issued by Department of Foreign Affair (DFA)</option>
                <option value="2">SSS ID or SSS UMID Card from  Social Security System (SSS)</option>
                <option value="3">GSIS ID or GSIS UMID Card Government Service Insurance</option>
                <option value="4">Driver`s Licensed from Land Transportation Office (LTO)</option>
                <option value="5">PRC ID from Professional Regulatory Commission (PRC)</option>
                <option value="6">OWWA ID Overseas Workers Welfare Administration (OWWA)</option>
                <option value="8">Voter`s ID from Commission on Elections (COMELEC)</option>
                <option value="9">Voter`s Certification from the Officer of Election with Dry Seal</option>
                <option value="10">Firearms Licensed from the Philippine National Police (PNP)</option>
                <option value="11">Senior Citizen`s ID from Local Government Unit (LGU)</option>
                <option value="12">Person`s with Disabilities (PWD) ID from Local Government Unit (LGU)</option>
                <option value="13">National Bureau of Investigation (NBI)</option>
                <option value="14">Alien Certification of Registration or Immigrant Certificate of Registration</option>
                <option value="15">PhilHealth ID (digitalized PVC)</option>
                <option value="16">Government Office and GOCC ID</option>
                <option value="17">Integrated Bar of the Philippines ID</option>
                <option value="18">School ID (for students) from the current School or University</option>
                <option value="19">Current Valid ePassport (for Renewal of ePassport)</option>
                <option value="20">For applicants based overseas, they may use  their host government issued IDs showing their Philippine citizenship</option>
            
            <?php

        } else if ($client_details['primary_id'] == 8) {

            ?>
                <option value="<?php echo $client_details['primary_id'] ?>"><?php echo $primary_id[$client_details['primary_id']] ?></option>
                <option value="1">Philippine Passport issued by Department of Foreign Affair (DFA)</option>
                <option value="2">SSS ID or SSS UMID Card from  Social Security System (SSS)</option>
                <option value="3">GSIS ID or GSIS UMID Card Government Service Insurance</option>
                <option value="4">Driver`s Licensed from Land Transportation Office (LTO)</option>
                <option value="5">PRC ID from Professional Regulatory Commission (PRC)</option>
                <option value="6">OWWA ID Overseas Workers Welfare Administration (OWWA)</option>
                <option value="7">iDOLE Card from Department of Labor & Employment (iDOLE)</option>
                <option value="9">Voter`s Certification from the Officer of Election with Dry Seal</option>
                <option value="10">Firearms Licensed from the Philippine National Police (PNP)</option>
                <option value="11">Senior Citizen`s ID from Local Government Unit (LGU)</option>
                <option value="12">Person`s with Disabilities (PWD) ID from Local Government Unit (LGU)</option>
                <option value="13">National Bureau of Investigation (NBI)</option>
                <option value="14">Alien Certification of Registration or Immigrant Certificate of Registration</option>
                <option value="15">PhilHealth ID (digitalized PVC)</option>
                <option value="16">Government Office and GOCC ID</option>
                <option value="17">Integrated Bar of the Philippines ID</option>
                <option value="18">School ID (for students) from the current School or University</option>
                <option value="19">Current Valid ePassport (for Renewal of ePassport)</option>
                <option value="20">For applicants based overseas, they may use  their host government issued IDs showing their Philippine citizenship</option>
            
            <?php

        } else if ($client_details['primary_id'] == 9) {

            ?>
                <option value="<?php echo $client_details['primary_id'] ?>"><?php echo $primary_id[$client_details['primary_id']] ?></option>
                <option value="1">Philippine Passport issued by Department of Foreign Affair (DFA)</option>
                <option value="2">SSS ID or SSS UMID Card from  Social Security System (SSS)</option>
                <option value="3">GSIS ID or GSIS UMID Card Government Service Insurance</option>
                <option value="4">Driver`s Licensed from Land Transportation Office (LTO)</option>
                <option value="5">PRC ID from Professional Regulatory Commission (PRC)</option>
                <option value="6">OWWA ID Overseas Workers Welfare Administration (OWWA)</option>
                <option value="7">iDOLE Card from Department of Labor & Employment (iDOLE)</option>
                <option value="8">Voter`s ID from Commission on Elections (COMELEC)</option>
                <option value="10">Firearms Licensed from the Philippine National Police (PNP)</option>
                <option value="11">Senior Citizen`s ID from Local Government Unit (LGU)</option>
                <option value="12">Person`s with Disabilities (PWD) ID from Local Government Unit (LGU)</option>
                <option value="13">National Bureau of Investigation (NBI)</option>
                <option value="14">Alien Certification of Registration or Immigrant Certificate of Registration</option>
                <option value="15">PhilHealth ID (digitalized PVC)</option>
                <option value="16">Government Office and GOCC ID</option>
                <option value="17">Integrated Bar of the Philippines ID</option>
                <option value="18">School ID (for students) from the current School or University</option>
                <option value="19">Current Valid ePassport (for Renewal of ePassport)</option>
                <option value="20">For applicants based overseas, they may use  their host government issued IDs showing their Philippine citizenship</option>
            
            <?php

        } else if ($client_details['primary_id'] == 10) {

            ?>
                <option value="<?php echo $client_details['primary_id'] ?>"><?php echo $primary_id[$client_details['primary_id']] ?></option>
                <option value="1">Philippine Passport issued by Department of Foreign Affair (DFA)</option>
                <option value="2">SSS ID or SSS UMID Card from  Social Security System (SSS)</option>
                <option value="3">GSIS ID or GSIS UMID Card Government Service Insurance</option>
                <option value="4">Driver`s Licensed from Land Transportation Office (LTO)</option>
                <option value="5">PRC ID from Professional Regulatory Commission (PRC)</option>
                <option value="6">OWWA ID Overseas Workers Welfare Administration (OWWA)</option>
                <option value="7">iDOLE Card from Department of Labor & Employment (iDOLE)</option>
                <option value="8">Voter`s ID from Commission on Elections (COMELEC)</option>
                <option value="9">Voter`s Certification from the Officer of Election with Dry Seal</option>
                <option value="11">Senior Citizen`s ID from Local Government Unit (LGU)</option>
                <option value="12">Person`s with Disabilities (PWD) ID from Local Government Unit (LGU)</option>
                <option value="13">National Bureau of Investigation (NBI)</option>
                <option value="14">Alien Certification of Registration or Immigrant Certificate of Registration</option>
                <option value="15">PhilHealth ID (digitalized PVC)</option>
                <option value="16">Government Office and GOCC ID</option>
                <option value="17">Integrated Bar of the Philippines ID</option>
                <option value="18">School ID (for students) from the current School or University</option>
                <option value="19">Current Valid ePassport (for Renewal of ePassport)</option>
                <option value="20">For applicants based overseas, they may use  their host government issued IDs showing their Philippine citizenship</option>
            
            <?php

        } else if ($client_details['primary_id'] == 11) {

            ?>
                <option value="<?php echo $client_details['primary_id'] ?>"><?php echo $primary_id[$client_details['primary_id']] ?></option>
                <option value="1">Philippine Passport issued by Department of Foreign Affair (DFA)</option>
                <option value="2">SSS ID or SSS UMID Card from  Social Security System (SSS)</option>
                <option value="3">GSIS ID or GSIS UMID Card Government Service Insurance</option>
                <option value="4">Driver`s Licensed from Land Transportation Office (LTO)</option>
                <option value="5">PRC ID from Professional Regulatory Commission (PRC)</option>
                <option value="6">OWWA ID Overseas Workers Welfare Administration (OWWA)</option>
                <option value="7">iDOLE Card from Department of Labor & Employment (iDOLE)</option>
                <option value="8">Voter`s ID from Commission on Elections (COMELEC)</option>
                <option value="9">Voter`s Certification from the Officer of Election with Dry Seal</option>
                <option value="10">Firearms Licensed from the Philippine National Police (PNP)</option>
                <option value="12">Person`s with Disabilities (PWD) ID from Local Government Unit (LGU)</option>
                <option value="13">National Bureau of Investigation (NBI)</option>
                <option value="14">Alien Certification of Registration or Immigrant Certificate of Registration</option>
                <option value="15">PhilHealth ID (digitalized PVC)</option>
                <option value="16">Government Office and GOCC ID</option>
                <option value="17">Integrated Bar of the Philippines ID</option>
                <option value="18">School ID (for students) from the current School or University</option>
                <option value="19">Current Valid ePassport (for Renewal of ePassport)</option>
                <option value="20">For applicants based overseas, they may use  their host government issued IDs showing their Philippine citizenship</option>
            
            <?php

        } else if ($client_details['primary_id'] == 12) {

            ?>
                <option value="<?php echo $client_details['primary_id'] ?>"><?php echo $primary_id[$client_details['primary_id']] ?></option>
                <option value="1">Philippine Passport issued by Department of Foreign Affair (DFA)</option>
                <option value="2">SSS ID or SSS UMID Card from  Social Security System (SSS)</option>
                <option value="3">GSIS ID or GSIS UMID Card Government Service Insurance</option>
                <option value="4">Driver`s Licensed from Land Transportation Office (LTO)</option>
                <option value="5">PRC ID from Professional Regulatory Commission (PRC)</option>
                <option value="6">OWWA ID Overseas Workers Welfare Administration (OWWA)</option>
                <option value="7">iDOLE Card from Department of Labor & Employment (iDOLE)</option>
                <option value="8">Voter`s ID from Commission on Elections (COMELEC)</option>
                <option value="9">Voter`s Certification from the Officer of Election with Dry Seal</option>
                <option value="10">Firearms Licensed from the Philippine National Police (PNP)</option>
                <option value="11">Senior Citizen`s ID from Local Government Unit (LGU)</option>
                <option value="13">National Bureau of Investigation (NBI)</option>
                <option value="14">Alien Certification of Registration or Immigrant Certificate of Registration</option>
                <option value="15">PhilHealth ID (digitalized PVC)</option>
                <option value="16">Government Office and GOCC ID</option>
                <option value="17">Integrated Bar of the Philippines ID</option>
                <option value="18">School ID (for students) from the current School or University</option>
                <option value="19">Current Valid ePassport (for Renewal of ePassport)</option>
                <option value="20">For applicants based overseas, they may use  their host government issued IDs showing their Philippine citizenship</option>
            
            <?php

        } else if ($client_details['primary_id'] == 13) {

            ?>
                <option value="<?php echo $client_details['primary_id'] ?>"><?php echo $primary_id[$client_details['primary_id']] ?></option>
                <option value="1">Philippine Passport issued by Department of Foreign Affair (DFA)</option>
                <option value="2">SSS ID or SSS UMID Card from  Social Security System (SSS)</option>
                <option value="3">GSIS ID or GSIS UMID Card Government Service Insurance</option>
                <option value="4">Driver`s Licensed from Land Transportation Office (LTO)</option>
                <option value="5">PRC ID from Professional Regulatory Commission (PRC)</option>
                <option value="6">OWWA ID Overseas Workers Welfare Administration (OWWA)</option>
                <option value="7">iDOLE Card from Department of Labor & Employment (iDOLE)</option>
                <option value="8">Voter`s ID from Commission on Elections (COMELEC)</option>
                <option value="9">Voter`s Certification from the Officer of Election with Dry Seal</option>
                <option value="10">Firearms Licensed from the Philippine National Police (PNP)</option>
                <option value="11">Senior Citizen`s ID from Local Government Unit (LGU)</option>
                <option value="12">Person`s with Disabilities (PWD) ID from Local Government Unit (LGU)</option>
                <option value="14">Alien Certification of Registration or Immigrant Certificate of Registration</option>
                <option value="15">PhilHealth ID (digitalized PVC)</option>
                <option value="16">Government Office and GOCC ID</option>
                <option value="17">Integrated Bar of the Philippines ID</option>
                <option value="18">School ID (for students) from the current School or University</option>
                <option value="19">Current Valid ePassport (for Renewal of ePassport)</option>
                <option value="20">For applicants based overseas, they may use  their host government issued IDs showing their Philippine citizenship</option>
            
            <?php

        } else if ($client_details['primary_id'] == 14) {

            ?>
                <option value="<?php echo $client_details['primary_id'] ?>"><?php echo $primary_id[$client_details['primary_id']] ?></option>
                <option value="1">Philippine Passport issued by Department of Foreign Affair (DFA)</option>
                <option value="2">SSS ID or SSS UMID Card from  Social Security System (SSS)</option>
                <option value="3">GSIS ID or GSIS UMID Card Government Service Insurance</option>
                <option value="4">Driver`s Licensed from Land Transportation Office (LTO)</option>
                <option value="5">PRC ID from Professional Regulatory Commission (PRC)</option>
                <option value="6">OWWA ID Overseas Workers Welfare Administration (OWWA)</option>
                <option value="7">iDOLE Card from Department of Labor & Employment (iDOLE)</option>
                <option value="8">Voter`s ID from Commission on Elections (COMELEC)</option>
                <option value="9">Voter`s Certification from the Officer of Election with Dry Seal</option>
                <option value="10">Firearms Licensed from the Philippine National Police (PNP)</option>
                <option value="11">Senior Citizen`s ID from Local Government Unit (LGU)</option>
                <option value="12">Person`s with Disabilities (PWD) ID from Local Government Unit (LGU)</option>
                <option value="13">National Bureau of Investigation (NBI)</option>
                <option value="15">PhilHealth ID (digitalized PVC)</option>
                <option value="16">Government Office and GOCC ID</option>
                <option value="17">Integrated Bar of the Philippines ID</option>
                <option value="18">School ID (for students) from the current School or University</option>
                <option value="19">Current Valid ePassport (for Renewal of ePassport)</option>
                <option value="20">For applicants based overseas, they may use  their host government issued IDs showing their Philippine citizenship</option>
            
            <?php

        } else if ($client_details['primary_id'] == 15) {

            ?>
                <option value="<?php echo $client_details['primary_id'] ?>"><?php echo $primary_id[$client_details['primary_id']] ?></option>
                <option value="1">Philippine Passport issued by Department of Foreign Affair (DFA)</option>
                <option value="2">SSS ID or SSS UMID Card from  Social Security System (SSS)</option>
                <option value="3">GSIS ID or GSIS UMID Card Government Service Insurance</option>
                <option value="4">Driver`s Licensed from Land Transportation Office (LTO)</option>
                <option value="5">PRC ID from Professional Regulatory Commission (PRC)</option>
                <option value="6">OWWA ID Overseas Workers Welfare Administration (OWWA)</option>
                <option value="7">iDOLE Card from Department of Labor & Employment (iDOLE)</option>
                <option value="8">Voter`s ID from Commission on Elections (COMELEC)</option>
                <option value="9">Voter`s Certification from the Officer of Election with Dry Seal</option>
                <option value="10">Firearms Licensed from the Philippine National Police (PNP)</option>
                <option value="11">Senior Citizen`s ID from Local Government Unit (LGU)</option>
                <option value="12">Person`s with Disabilities (PWD) ID from Local Government Unit (LGU)</option>
                <option value="13">National Bureau of Investigation (NBI)</option>
                <option value="14">Alien Certification of Registration or Immigrant Certificate of Registration</option>
                <option value="16">Government Office and GOCC ID</option>
                <option value="17">Integrated Bar of the Philippines ID</option>
                <option value="18">School ID (for students) from the current School or University</option>
                <option value="19">Current Valid ePassport (for Renewal of ePassport)</option>
                <option value="20">For applicants based overseas, they may use  their host government issued IDs showing their Philippine citizenship</option>
            
            <?php

        } else if ($client_details['primary_id'] == 16) {

            ?>
                <option value="<?php echo $client_details['primary_id'] ?>"><?php echo $primary_id[$client_details['primary_id']] ?></option>
                <option value="1">Philippine Passport issued by Department of Foreign Affair (DFA)</option>
                <option value="2">SSS ID or SSS UMID Card from  Social Security System (SSS)</option>
                <option value="3">GSIS ID or GSIS UMID Card Government Service Insurance</option>
                <option value="4">Driver`s Licensed from Land Transportation Office (LTO)</option>
                <option value="5">PRC ID from Professional Regulatory Commission (PRC)</option>
                <option value="6">OWWA ID Overseas Workers Welfare Administration (OWWA)</option>
                <option value="7">iDOLE Card from Department of Labor & Employment (iDOLE)</option>
                <option value="8">Voter`s ID from Commission on Elections (COMELEC)</option>
                <option value="9">Voter`s Certification from the Officer of Election with Dry Seal</option>
                <option value="10">Firearms Licensed from the Philippine National Police (PNP)</option>
                <option value="11">Senior Citizen`s ID from Local Government Unit (LGU)</option>
                <option value="12">Person`s with Disabilities (PWD) ID from Local Government Unit (LGU)</option>
                <option value="13">National Bureau of Investigation (NBI)</option>
                <option value="14">Alien Certification of Registration or Immigrant Certificate of Registration</option>
                <option value="15">PhilHealth ID (digitalized PVC)</option>
                <option value="17">Integrated Bar of the Philippines ID</option>
                <option value="18">School ID (for students) from the current School or University</option>
                <option value="19">Current Valid ePassport (for Renewal of ePassport)</option>
                <option value="20">For applicants based overseas, they may use  their host government issued IDs showing their Philippine citizenship</option>
            
            <?php

        } else if ($client_details['primary_id'] == 17) {

            ?>
                <option value="<?php echo $client_details['primary_id'] ?>"><?php echo $primary_id[$client_details['primary_id']] ?></option>
                <option value="1">Philippine Passport issued by Department of Foreign Affair (DFA)</option>
                <option value="2">SSS ID or SSS UMID Card from  Social Security System (SSS)</option>
                <option value="3">GSIS ID or GSIS UMID Card Government Service Insurance</option>
                <option value="4">Driver`s Licensed from Land Transportation Office (LTO)</option>
                <option value="5">PRC ID from Professional Regulatory Commission (PRC)</option>
                <option value="6">OWWA ID Overseas Workers Welfare Administration (OWWA)</option>
                <option value="7">iDOLE Card from Department of Labor & Employment (iDOLE)</option>
                <option value="8">Voter`s ID from Commission on Elections (COMELEC)</option>
                <option value="9">Voter`s Certification from the Officer of Election with Dry Seal</option>
                <option value="10">Firearms Licensed from the Philippine National Police (PNP)</option>
                <option value="11">Senior Citizen`s ID from Local Government Unit (LGU)</option>
                <option value="12">Person`s with Disabilities (PWD) ID from Local Government Unit (LGU)</option>
                <option value="13">National Bureau of Investigation (NBI)</option>
                <option value="14">Alien Certification of Registration or Immigrant Certificate of Registration</option>
                <option value="15">PhilHealth ID (digitalized PVC)</option>
                <option value="16">Government Office and GOCC ID</option>
                <option value="18">School ID (for students) from the current School or University</option>
                <option value="19">Current Valid ePassport (for Renewal of ePassport)</option>
                <option value="20">For applicants based overseas, they may use  their host government issued IDs showing their Philippine citizenship</option>
            
            <?php

        } else if ($client_details['primary_id'] == 18) {

            ?>
                <option value="<?php echo $client_details['primary_id'] ?>"><?php echo $primary_id[$client_details['primary_id']] ?></option>
                <option value="1">Philippine Passport issued by Department of Foreign Affair (DFA)</option>
                <option value="2">SSS ID or SSS UMID Card from  Social Security System (SSS)</option>
                <option value="3">GSIS ID or GSIS UMID Card Government Service Insurance</option>
                <option value="4">Driver`s Licensed from Land Transportation Office (LTO)</option>
                <option value="5">PRC ID from Professional Regulatory Commission (PRC)</option>
                <option value="6">OWWA ID Overseas Workers Welfare Administration (OWWA)</option>
                <option value="7">iDOLE Card from Department of Labor & Employment (iDOLE)</option>
                <option value="8">Voter`s ID from Commission on Elections (COMELEC)</option>
                <option value="9">Voter`s Certification from the Officer of Election with Dry Seal</option>
                <option value="10">Firearms Licensed from the Philippine National Police (PNP)</option>
                <option value="11">Senior Citizen`s ID from Local Government Unit (LGU)</option>
                <option value="12">Person`s with Disabilities (PWD) ID from Local Government Unit (LGU)</option>
                <option value="13">National Bureau of Investigation (NBI)</option>
                <option value="14">Alien Certification of Registration or Immigrant Certificate of Registration</option>
                <option value="15">PhilHealth ID (digitalized PVC)</option>
                <option value="16">Government Office and GOCC ID</option>
                <option value="17">Integrated Bar of the Philippines ID</option>
                <option value="19">Current Valid ePassport (for Renewal of ePassport)</option>
                <option value="20">For applicants based overseas, they may use  their host government issued IDs showing their Philippine citizenship</option>
            
            <?php

        } else if ($client_details['primary_id'] == 19) {

            ?>
                <option value="<?php echo $client_details['primary_id'] ?>"><?php echo $primary_id[$client_details['primary_id']] ?></option>
                <option value="1">Philippine Passport issued by Department of Foreign Affair (DFA)</option>
                <option value="2">SSS ID or SSS UMID Card from  Social Security System (SSS)</option>
                <option value="3">GSIS ID or GSIS UMID Card Government Service Insurance</option>
                <option value="4">Driver`s Licensed from Land Transportation Office (LTO)</option>
                <option value="5">PRC ID from Professional Regulatory Commission (PRC)</option>
                <option value="6">OWWA ID Overseas Workers Welfare Administration (OWWA)</option>
                <option value="7">iDOLE Card from Department of Labor & Employment (iDOLE)</option>
                <option value="8">Voter`s ID from Commission on Elections (COMELEC)</option>
                <option value="9">Voter`s Certification from the Officer of Election with Dry Seal</option>
                <option value="10">Firearms Licensed from the Philippine National Police (PNP)</option>
                <option value="11">Senior Citizen`s ID from Local Government Unit (LGU)</option>
                <option value="12">Person`s with Disabilities (PWD) ID from Local Government Unit (LGU)</option>
                <option value="13">National Bureau of Investigation (NBI)</option>
                <option value="14">Alien Certification of Registration or Immigrant Certificate of Registration</option>
                <option value="15">PhilHealth ID (digitalized PVC)</option>
                <option value="16">Government Office and GOCC ID</option>
                <option value="17">Integrated Bar of the Philippines ID</option>
                <option value="18">School ID (for students) from the current School or University</option>
                <option value="20">For applicants based overseas, they may use  their host government issued IDs showing their Philippine citizenship</option>
            
            <?php

        } else if ($client_details['primary_id'] == 20) {

            ?>
                <option value="<?php echo $client_details['primary_id'] ?>"><?php echo $primary_id[$client_details['primary_id']] ?></option>
                <option value="1">Philippine Passport issued by Department of Foreign Affair (DFA)</option>
                <option value="2">SSS ID or SSS UMID Card from  Social Security System (SSS)</option>
                <option value="3">GSIS ID or GSIS UMID Card Government Service Insurance</option>
                <option value="4">Driver`s Licensed from Land Transportation Office (LTO)</option>
                <option value="5">PRC ID from Professional Regulatory Commission (PRC)</option>
                <option value="6">OWWA ID Overseas Workers Welfare Administration (OWWA)</option>
                <option value="7">iDOLE Card from Department of Labor & Employment (iDOLE)</option>
                <option value="8">Voter`s ID from Commission on Elections (COMELEC)</option>
                <option value="9">Voter`s Certification from the Officer of Election with Dry Seal</option>
                <option value="10">Firearms Licensed from the Philippine National Police (PNP)</option>
                <option value="11">Senior Citizen`s ID from Local Government Unit (LGU)</option>
                <option value="12">Person`s with Disabilities (PWD) ID from Local Government Unit (LGU)</option>
                <option value="13">National Bureau of Investigation (NBI)</option>
                <option value="14">Alien Certification of Registration or Immigrant Certificate of Registration</option>
                <option value="15">PhilHealth ID (digitalized PVC)</option>
                <option value="16">Government Office and GOCC ID</option>
                <option value="17">Integrated Bar of the Philippines ID</option>
                <option value="18">School ID (for students) from the current School or University</option>
                <option value="19">Current Valid ePassport (for Renewal of ePassport)</option>
            
            <?php

        }
    
    }
    
    public function secondary_ids() {
    
        $query_client_details = $this->connection->prepare(
            
            "SELECT clients.client_id,
                    clients.secondary_id
    
            FROM clients
            
            WHERE clients.client_id = '". $_GET['client_id'] ."'"
        
        );
    
        $query_client_details->execute();
    
        $client_details = $query_client_details->fetch(PDO::FETCH_ASSOC);
    
        $secondary_id = array(
            1 => 'TIN ID',
            2 => 'POSTAL ID (issued 2015 onwards)',
            3 => 'Barangay Certification',
            4 => 'Government Service Insurance System (GSIS) e-Card',
            5 => 'Seaman`s Book',
            6 => 'Certification from the National Council for the Welfare of Disabled Person`s (NCWDP)',
            7 => 'Department of Social Welfare & Development (DSWD) Certification',
            8 => 'Company ID`s issued by Private Entities or Institutions registered with or supervised or regulated either by the BSP, SEC or IC',
            9 => 'Police Clearance / PNP Certification',
            10 => 'Barangay Clearance',
            11 => 'Cedula or Community Tax Certificate',
            12 => 'Government Service Record',
            13 => 'Elementary or High School Form 137 for Students',
            14 => 'Transcript of Records from University or College',
            15 => 'Land Title',
            16 => 'PSA Marriage Contract',
            17 => 'PSA Birth Certificate',
        );
    
        if ($client_details['secondary_id'] == 1) {

            ?>
                <option value="<?php echo $client_details['secondary_id'] ?>"><?php echo $secondary_id[$client_details['secondary_id']] ?></option>
                <option value="2">POSTAL ID (issued 2015 onwards)</option>
                <option value="3">Barangay Certification</option>
                <option value="4">Government Service Insurance System (GSIS) e-Card</option>
                <option value="5">Seaman`s Book</option>
                <option value="6">Certification from the National Council for the Welfare of Disabled Person`s (NCWDP)</option>
                <option value="7">Department of Social Welfare & Development (DSWD) Certification</option>
                <option value="8">Company ID`s issued by Private Entities or Institutions registered with or supervised or regulated either by the BSP, SEC or IC</option>
                <option value="9">Police Clearance / PNP Certification</option>
                <option value="10">Barangay Clearance</option>
                <option value="11">Cedula or Community Tax Certificate</option>
                <option value="12">Government Service Record</option>
                <option value="13">Elementary or High School Form 137 for Students</option>
                <option value="14">Transcript of Records from University or College</option>
                <option value="15">Land Title</option>
                <option value="16">PSA Marriage Contract</option>
                <option value="17">PSA Birth Certificate</option>
            
            <?php

        } else if ($client_details['secondary_id'] == 2) {

            ?>
                <option value="<?php echo $client_details['secondary_id'] ?>"><?php echo $secondary_id[$client_details['secondary_id']] ?></option>
                <option value="1">TIN ID</option>
                <option value="3">Barangay Certification</option>
                <option value="4">Government Service Insurance System (GSIS) e-Card</option>
                <option value="5">Seaman`s Book</option>
                <option value="6">Certification from the National Council for the Welfare of Disabled Person`s (NCWDP)</option>
                <option value="7">Department of Social Welfare & Development (DSWD) Certification</option>
                <option value="8">Company ID`s issued by Private Entities or Institutions registered with or supervised or regulated either by the BSP, SEC or IC</option>
                <option value="9">Police Clearance / PNP Certification</option>
                <option value="10">Barangay Clearance</option>
                <option value="11">Cedula or Community Tax Certificate</option>
                <option value="12">Government Service Record</option>
                <option value="13">Elementary or High School Form 137 for Students</option>
                <option value="14">Transcript of Records from University or College</option>
                <option value="15">Land Title</option>
                <option value="16">PSA Marriage Contract</option>
                <option value="17">PSA Birth Certificate</option>
            
            <?php

        } else if ($client_details['secondary_id'] == 3) {

            ?>
                <option value="<?php echo $client_details['secondary_id'] ?>"><?php echo $secondary_id[$client_details['secondary_id']] ?></option>
                <option value="1">TIN ID</option>
                <option value="2">POSTAL ID (issued 2015 onwards)</option>
                <option value="4">Government Service Insurance System (GSIS) e-Card</option>
                <option value="5">Seaman`s Book</option>
                <option value="6">Certification from the National Council for the Welfare of Disabled Person`s (NCWDP)</option>
                <option value="7">Department of Social Welfare & Development (DSWD) Certification</option>
                <option value="8">Company ID`s issued by Private Entities or Institutions registered with or supervised or regulated either by the BSP, SEC or IC</option>
                <option value="9">Police Clearance / PNP Certification</option>
                <option value="10">Barangay Clearance</option>
                <option value="11">Cedula or Community Tax Certificate</option>
                <option value="12">Government Service Record</option>
                <option value="13">Elementary or High School Form 137 for Students</option>
                <option value="14">Transcript of Records from University or College</option>
                <option value="15">Land Title</option>
                <option value="16">PSA Marriage Contract</option>
                <option value="17">PSA Birth Certificate</option>
            
            <?php

        } else if ($client_details['secondary_id'] == 4) {

            ?>
                <option value="<?php echo $client_details['secondary_id'] ?>"><?php echo $secondary_id[$client_details['secondary_id']] ?></option>
                <option value="1">TIN ID</option>
                <option value="2">POSTAL ID (issued 2015 onwards)</option>
                <option value="3">Barangay Certification</option>
                <option value="5">Seaman`s Book</option>
                <option value="6">Certification from the National Council for the Welfare of Disabled Person`s (NCWDP)</option>
                <option value="7">Department of Social Welfare & Development (DSWD) Certification</option>
                <option value="8">Company ID`s issued by Private Entities or Institutions registered with or supervised or regulated either by the BSP, SEC or IC</option>
                <option value="9">Police Clearance / PNP Certification</option>
                <option value="10">Barangay Clearance</option>
                <option value="11">Cedula or Community Tax Certificate</option>
                <option value="12">Government Service Record</option>
                <option value="13">Elementary or High School Form 137 for Students</option>
                <option value="14">Transcript of Records from University or College</option>
                <option value="15">Land Title</option>
                <option value="16">PSA Marriage Contract</option>
                <option value="17">PSA Birth Certificate</option>
            
            <?php

        } if ($client_details['secondary_id'] == 5) {

            ?>
                <option value="<?php echo $client_details['secondary_id'] ?>"><?php echo $secondary_id[$client_details['secondary_id']] ?></option>
                <option value="1">TIN ID</option>
                <option value="2">POSTAL ID (issued 2015 onwards)</option>
                <option value="3">Barangay Certification</option>
                <option value="4">Government Service Insurance System (GSIS) e-Card</option>
                <option value="6">Certification from the National Council for the Welfare of Disabled Person`s (NCWDP)</option>
                <option value="7">Department of Social Welfare & Development (DSWD) Certification</option>
                <option value="8">Company ID`s issued by Private Entities or Institutions registered with or supervised or regulated either by the BSP, SEC or IC</option>
                <option value="9">Police Clearance / PNP Certification</option>
                <option value="10">Barangay Clearance</option>
                <option value="11">Cedula or Community Tax Certificate</option>
                <option value="12">Government Service Record</option>
                <option value="13">Elementary or High School Form 137 for Students</option>
                <option value="14">Transcript of Records from University or College</option>
                <option value="15">Land Title</option>
                <option value="16">PSA Marriage Contract</option>
                <option value="17">PSA Birth Certificate</option>
            
            <?php

        } else if ($client_details['secondary_id'] == 6) {

            ?>
                <option value="<?php echo $client_details['secondary_id'] ?>"><?php echo $secondary_id[$client_details['secondary_id']] ?></option>
                <option value="1">TIN ID</option>
                <option value="2">POSTAL ID (issued 2015 onwards)</option>
                <option value="3">Barangay Certification</option>
                <option value="4">Government Service Insurance System (GSIS) e-Card</option>
                <option value="5">Seaman`s Book</option>
                <option value="7">Department of Social Welfare & Development (DSWD) Certification</option>
                <option value="8">Company ID`s issued by Private Entities or Institutions registered with or supervised or regulated either by the BSP, SEC or IC</option>
                <option value="9">Police Clearance / PNP Certification</option>
                <option value="10">Barangay Clearance</option>
                <option value="11">Cedula or Community Tax Certificate</option>
                <option value="12">Government Service Record</option>
                <option value="13">Elementary or High School Form 137 for Students</option>
                <option value="14">Transcript of Records from University or College</option>
                <option value="15">Land Title</option>
                <option value="16">PSA Marriage Contract</option>
                <option value="17">PSA Birth Certificate</option>
            
            <?php

        } else if ($client_details['secondary_id'] == 7) {

            ?>
                <option value="<?php echo $client_details['secondary_id'] ?>"><?php echo $secondary_id[$client_details['secondary_id']] ?></option>
                <option value="1">TIN ID</option>
                <option value="2">POSTAL ID (issued 2015 onwards)</option>
                <option value="3">Barangay Certification</option>
                <option value="4">Government Service Insurance System (GSIS) e-Card</option>
                <option value="5">Seaman`s Book</option>
                <option value="6">Certification from the National Council for the Welfare of Disabled Person`s (NCWDP)</option>
                <option value="8">Company ID`s issued by Private Entities or Institutions registered with or supervised or regulated either by the BSP, SEC or IC</option>
                <option value="9">Police Clearance / PNP Certification</option>
                <option value="10">Barangay Clearance</option>
                <option value="11">Cedula or Community Tax Certificate</option>
                <option value="12">Government Service Record</option>
                <option value="13">Elementary or High School Form 137 for Students</option>
                <option value="14">Transcript of Records from University or College</option>
                <option value="15">Land Title</option>
                <option value="16">PSA Marriage Contract</option>
                <option value="17">PSA Birth Certificate</option>
            
            <?php

        } else if ($client_details['secondary_id'] == 8) {

            ?>
                <option value="<?php echo $client_details['secondary_id'] ?>"><?php echo $secondary_id[$client_details['secondary_id']] ?></option>
                <option value="1">TIN ID</option>
                <option value="2">POSTAL ID (issued 2015 onwards)</option>
                <option value="3">Barangay Certification</option>
                <option value="4">Government Service Insurance System (GSIS) e-Card</option>
                <option value="5">Seaman`s Book</option>
                <option value="6">Certification from the National Council for the Welfare of Disabled Person`s (NCWDP)</option>
                <option value="7">Department of Social Welfare & Development (DSWD) Certification</option>
                <option value="9">Police Clearance / PNP Certification</option>
                <option value="10">Barangay Clearance</option>
                <option value="11">Cedula or Community Tax Certificate</option>
                <option value="12">Government Service Record</option>
                <option value="13">Elementary or High School Form 137 for Students</option>
                <option value="14">Transcript of Records from University or College</option>
                <option value="15">Land Title</option>
                <option value="16">PSA Marriage Contract</option>
                <option value="17">PSA Birth Certificate</option>
            
            <?php

        } else if ($client_details['secondary_id'] == 9) {

            ?>
                <option value="<?php echo $client_details['secondary_id'] ?>"><?php echo $secondary_id[$client_details['secondary_id']] ?></option>
                <option value="1">TIN ID</option>
                <option value="2">POSTAL ID (issued 2015 onwards)</option>
                <option value="3">Barangay Certification</option>
                <option value="4">Government Service Insurance System (GSIS) e-Card</option>
                <option value="5">Seaman`s Book</option>
                <option value="6">Certification from the National Council for the Welfare of Disabled Person`s (NCWDP)</option>
                <option value="7">Department of Social Welfare & Development (DSWD) Certification</option>
                <option value="8">Company ID`s issued by Private Entities or Institutions registered with or supervised or regulated either by the BSP, SEC or IC</option>
                <option value="10">Barangay Clearance</option>
                <option value="11">Cedula or Community Tax Certificate</option>
                <option value="12">Government Service Record</option>
                <option value="13">Elementary or High School Form 137 for Students</option>
                <option value="14">Transcript of Records from University or College</option>
                <option value="15">Land Title</option>
                <option value="16">PSA Marriage Contract</option>
                <option value="17">PSA Birth Certificate</option>
            
            <?php

        } else if ($client_details['secondary_id'] == 10) {

            ?>
                <option value="<?php echo $client_details['secondary_id'] ?>"><?php echo $secondary_id[$client_details['secondary_id']] ?></option>
                <option value="1">TIN ID</option>
                <option value="2">POSTAL ID (issued 2015 onwards)</option>
                <option value="3">Barangay Certification</option>
                <option value="4">Government Service Insurance System (GSIS) e-Card</option>
                <option value="5">Seaman`s Book</option>
                <option value="6">Certification from the National Council for the Welfare of Disabled Person`s (NCWDP)</option>
                <option value="7">Department of Social Welfare & Development (DSWD) Certification</option>
                <option value="8">Company ID`s issued by Private Entities or Institutions registered with or supervised or regulated either by the BSP, SEC or IC</option>
                <option value="9">Police Clearance / PNP Certification</option>
                <option value="11">Cedula or Community Tax Certificate</option>
                <option value="12">Government Service Record</option>
                <option value="13">Elementary or High School Form 137 for Students</option>
                <option value="14">Transcript of Records from University or College</option>
                <option value="15">Land Title</option>
                <option value="16">PSA Marriage Contract</option>
                <option value="17">PSA Birth Certificate</option>
            
            <?php

        } else if ($client_details['secondary_id'] == 11) {

            ?>
                <option value="<?php echo $client_details['secondary_id'] ?>"><?php echo $secondary_id[$client_details['secondary_id']] ?></option>
                <option value="1">TIN ID</option>
                <option value="2">POSTAL ID (issued 2015 onwards)</option>
                <option value="3">Barangay Certification</option>
                <option value="4">Government Service Insurance System (GSIS) e-Card</option>
                <option value="5">Seaman`s Book</option>
                <option value="6">Certification from the National Council for the Welfare of Disabled Person`s (NCWDP)</option>
                <option value="7">Department of Social Welfare & Development (DSWD) Certification</option>
                <option value="8">Company ID`s issued by Private Entities or Institutions registered with or supervised or regulated either by the BSP, SEC or IC</option>
                <option value="9">Police Clearance / PNP Certification</option>
                <option value="10">Barangay Clearance</option>
                <option value="12">Government Service Record</option>
                <option value="13">Elementary or High School Form 137 for Students</option>
                <option value="14">Transcript of Records from University or College</option>
                <option value="15">Land Title</option>
                <option value="16">PSA Marriage Contract</option>
                <option value="17">PSA Birth Certificate</option>
            
            <?php

        } else if ($client_details['secondary_id'] == 12) {

            ?>
                <option value="<?php echo $client_details['secondary_id'] ?>"><?php echo $secondary_id[$client_details['secondary_id']] ?></option>
                <option value="1">TIN ID</option>
                <option value="2">POSTAL ID (issued 2015 onwards)</option>
                <option value="3">Barangay Certification</option>
                <option value="4">Government Service Insurance System (GSIS) e-Card</option>
                <option value="5">Seaman`s Book</option>
                <option value="6">Certification from the National Council for the Welfare of Disabled Person`s (NCWDP)</option>
                <option value="7">Department of Social Welfare & Development (DSWD) Certification</option>
                <option value="8">Company ID`s issued by Private Entities or Institutions registered with or supervised or regulated either by the BSP, SEC or IC</option>
                <option value="9">Police Clearance / PNP Certification</option>
                <option value="10">Barangay Clearance</option>
                <option value="11">Cedula or Community Tax Certificate</option>
                <option value="13">Elementary or High School Form 137 for Students</option>
                <option value="14">Transcript of Records from University or College</option>
                <option value="15">Land Title</option>
                <option value="16">PSA Marriage Contract</option>
                <option value="17">PSA Birth Certificate</option>
            
            <?php

        } else if ($client_details['secondary_id'] == 13) {

            ?>
                <option value="<?php echo $client_details['secondary_id'] ?>"><?php echo $secondary_id[$client_details['secondary_id']] ?></option>
                <option value="1">TIN ID</option>
                <option value="2">POSTAL ID (issued 2015 onwards)</option>
                <option value="3">Barangay Certification</option>
                <option value="4">Government Service Insurance System (GSIS) e-Card</option>
                <option value="5">Seaman`s Book</option>
                <option value="6">Certification from the National Council for the Welfare of Disabled Person`s (NCWDP)</option>
                <option value="7">Department of Social Welfare & Development (DSWD) Certification</option>
                <option value="8">Company ID`s issued by Private Entities or Institutions registered with or supervised or regulated either by the BSP, SEC or IC</option>
                <option value="9">Police Clearance / PNP Certification</option>
                <option value="10">Barangay Clearance</option>
                <option value="11">Cedula or Community Tax Certificate</option>
                <option value="12">Government Service Record</option>
                <option value="14">Transcript of Records from University or College</option>
                <option value="15">Land Title</option>
                <option value="16">PSA Marriage Contract</option>
                <option value="17">PSA Birth Certificate</option>
            
            <?php

        } else if ($client_details['secondary_id'] == 14) {

            ?>
                <option value="<?php echo $client_details['secondary_id'] ?>"><?php echo $secondary_id[$client_details['secondary_id']] ?></option>
                <option value="1">TIN ID</option>
                <option value="2">POSTAL ID (issued 2015 onwards)</option>
                <option value="3">Barangay Certification</option>
                <option value="4">Government Service Insurance System (GSIS) e-Card</option>
                <option value="5">Seaman`s Book</option>
                <option value="6">Certification from the National Council for the Welfare of Disabled Person`s (NCWDP)</option>
                <option value="7">Department of Social Welfare & Development (DSWD) Certification</option>
                <option value="8">Company ID`s issued by Private Entities or Institutions registered with or supervised or regulated either by the BSP, SEC or IC</option>
                <option value="9">Police Clearance / PNP Certification</option>
                <option value="10">Barangay Clearance</option>
                <option value="11">Cedula or Community Tax Certificate</option>
                <option value="12">Government Service Record</option>
                <option value="13">Elementary or High School Form 137 for Students</option>
                <option value="15">Land Title</option>
                <option value="16">PSA Marriage Contract</option>
                <option value="17">PSA Birth Certificate</option>
            
            <?php

        } else if ($client_details['secondary_id'] == 15) {

            ?>
                <option value="<?php echo $client_details['secondary_id'] ?>"><?php echo $secondary_id[$client_details['secondary_id']] ?></option>
                <option value="1">TIN ID</option>
                <option value="2">POSTAL ID (issued 2015 onwards)</option>
                <option value="3">Barangay Certification</option>
                <option value="4">Government Service Insurance System (GSIS) e-Card</option>
                <option value="5">Seaman`s Book</option>
                <option value="6">Certification from the National Council for the Welfare of Disabled Person`s (NCWDP)</option>
                <option value="7">Department of Social Welfare & Development (DSWD) Certification</option>
                <option value="8">Company ID`s issued by Private Entities or Institutions registered with or supervised or regulated either by the BSP, SEC or IC</option>
                <option value="9">Police Clearance / PNP Certification</option>
                <option value="10">Barangay Clearance</option>
                <option value="11">Cedula or Community Tax Certificate</option>
                <option value="12">Government Service Record</option>
                <option value="13">Elementary or High School Form 137 for Students</option>
                <option value="14">Transcript of Records from University or College</option>
                <option value="16">PSA Marriage Contract</option>
                <option value="17">PSA Birth Certificate</option>
            
            <?php

        } else if ($client_details['secondary_id'] == 16) {

            ?>
                <option value="<?php echo $client_details['secondary_id'] ?>"><?php echo $secondary_id[$client_details['secondary_id']] ?></option>
                <option value="1">TIN ID</option>
                <option value="2">POSTAL ID (issued 2015 onwards)</option>
                <option value="3">Barangay Certification</option>
                <option value="4">Government Service Insurance System (GSIS) e-Card</option>
                <option value="5">Seaman`s Book</option>
                <option value="6">Certification from the National Council for the Welfare of Disabled Person`s (NCWDP)</option>
                <option value="7">Department of Social Welfare & Development (DSWD) Certification</option>
                <option value="8">Company ID`s issued by Private Entities or Institutions registered with or supervised or regulated either by the BSP, SEC or IC</option>
                <option value="9">Police Clearance / PNP Certification</option>
                <option value="10">Barangay Clearance</option>
                <option value="11">Cedula or Community Tax Certificate</option>
                <option value="12">Government Service Record</option>
                <option value="13">Elementary or High School Form 137 for Students</option>
                <option value="14">Transcript of Records from University or College</option>
                <option value="15">Land Title</option>
                <option value="17">PSA Birth Certificate</option>
            
            <?php

        } else if ($client_details['secondary_id'] == 17) {

            ?>
                <option value="<?php echo $client_details['secondary_id'] ?>"><?php echo $secondary_id[$client_details['secondary_id']] ?></option>
                <option value="1">TIN ID</option>
                <option value="2">POSTAL ID (issued 2015 onwards)</option>
                <option value="3">Barangay Certification</option>
                <option value="4">Government Service Insurance System (GSIS) e-Card</option>
                <option value="5">Seaman`s Book</option>
                <option value="6">Certification from the National Council for the Welfare of Disabled Person`s (NCWDP)</option>
                <option value="7">Department of Social Welfare & Development (DSWD) Certification</option>
                <option value="8">Company ID`s issued by Private Entities or Institutions registered with or supervised or regulated either by the BSP, SEC or IC</option>
                <option value="9">Police Clearance / PNP Certification</option>
                <option value="10">Barangay Clearance</option>
                <option value="11">Cedula or Community Tax Certificate</option>
                <option value="12">Government Service Record</option>
                <option value="13">Elementary or High School Form 137 for Students</option>
                <option value="14">Transcript of Records from University or College</option>
                <option value="15">Land Title</option>
                <option value="16">PSA Marriage Contract</option>
            
            <?php

        }
    
    }
    
}

?>