<?php
// One-time patch: add seqTrx, update Trx inserts, add error logging
// Run once from browser then delete

$file = __DIR__ . '/upfiletanah_v2.php';
$content = file_get_contents($file);
if ($content === false) { die("Cannot read file"); }

$changes = 0;

// ---- Change 1: add seqTrx init right after the $seq init block ----
$old1 = '// Continue from the latest stored seqn for this folder/group/detail.' . "\r\n";
// find the one inside the while($rowcntseqn) block — it appears right before //$log
$old1_context = '// Continue from the latest stored seqn for this folder/group/detail.' . "\r\n" . "\t\t\t\t\t\t\t//" ;
$new1_context = '// Continue from the latest stored seqn for this folder/group/detail.' . "\r\n"
    . "\t\t\t\t\t\t\t\t\t\t// Separate seqTrx for Trx_Land_Detail/Trx_Land_Attach (independent of staging table)\r\n"
    . "\t\t\t\t\t\t\t\t\t\t\$sqlchkmaxseqntrx=\"select max(Detail_Seqn) as maxseqntrx from dbo.Trx_Land_Detail where Doc_Type='TNH' and Land_Folder='\".\$rowtmpheader['Tmp_Folder'].\"' \";\r\n"
    . "\t\t\t\t\t\t\t\t\t\t\$sqlchkmaxseqntrx.=\"and DP_Group_Code='\".\$rowcntseqn['DP_Group_Code'].\"' and DP_Detail_Code='\".\$rowcntseqn['DP_Detail_Code'].\"'\";\r\n"
    . "\t\t\t\t\t\t\t\t\t\t\$reschkmaxseqntrx=runSQL_srv_amecs(\$sqlchkmaxseqntrx);\r\n"
    . "\t\t\t\t\t\t\t\t\t\t\$rowchkmaxseqntrx=\$reschkmaxseqntrx->fetch( PDO::FETCH_ASSOC );\r\n"
    . "\t\t\t\t\t\t\t\t\t\t\$seqTrx = 0;\r\n"
    . "\t\t\t\t\t\t\t\t\t\tif(\$rowchkmaxseqntrx && \$rowchkmaxseqntrx['maxseqntrx'] !== null){\r\n"
    . "\t\t\t\t\t\t\t\t\t\t\t\$seqTrx = (int)\$rowchkmaxseqntrx['maxseqntrx'];\r\n"
    . "\t\t\t\t\t\t\t\t\t\t}\r\n"
    . "\t\t\t\t\t\t\t//";

if (strpos($content, $old1_context) !== false) {
    $content = str_replace($old1_context, $new1_context, $content);
    $changes++;
    echo "Change 1 applied: seqTrx init added<br>";
} else {
    echo "Change 1 NOT FOUND<br>";
}

// ---- Change 2: increment $seqTrx++ alongside $seq++ in foreach($bridgeRows) ----
// Find the exact line: tabs + $seq++; followed by tabs + $sqlinstmpdetail
// We look for the one inside foreach($bridgeRows)
$old2_marker = "\$seq++;\r\n\t\t\t\t\t\t\t\t\t\t\$sqlinstmpdetail=\"insert into dbo.Template_Upload_Detail values\";";
$new2_marker = "\$seq++;\r\n\t\t\t\t\t\t\t\t\t\t\$seqTrx++;\r\n\t\t\t\t\t\t\t\t\t\t\$sqlinstmpdetail=\"insert into dbo.Template_Upload_Detail values\";";
if (strpos($content, $old2_marker) !== false) {
    $content = str_replace($old2_marker, $new2_marker, $content);
    $changes++;
    echo "Change 2 applied: seqTrx++ added in foreach loop<br>";
} else {
    echo "Change 2 NOT FOUND — trying variant<br>";
    // Try without CRLF
    $old2b = "\$seq++;\n\t\t\t\t\t\t\t\t\t\t\$sqlinstmpdetail=\"insert into dbo.Template_Upload_Detail values\";";
    $new2b = "\$seq++;\n\t\t\t\t\t\t\t\t\t\t\$seqTrx++;\n\t\t\t\t\t\t\t\t\t\t\$sqlinstmpdetail=\"insert into dbo.Template_Upload_Detail values\";";
    if (strpos($content, $old2b) !== false) {
        $content = str_replace($old2b, $new2b, $content);
        $changes++;
        echo "Change 2b applied<br>";
    } else {
        echo "Change 2 still NOT FOUND<br>";
    }
}

// ---- Change 3: use $seqTrx in Trx_Land_Detail seqn field ----
$old3 = "\$sqlinslanddet.=\$rowtmpbridge['DP_Detail_Code'].\"','\". \$rowdpcol['Col_Name1'].\"',\".\$seq.\",'\". \$rowdpcol['Col_Setup'].\"','\". \$rowdpcol['Col_Desc'].\",\";";
$new3 = "\$sqlinslanddet.=\$rowtmpbridge['DP_Detail_Code'].\"','\". \$rowdpcol['Col_Name1'].\"',\".\$seqTrx.\",'\". \$rowdpcol['Col_Setup'].\"','\". \$rowdpcol['Col_Desc'].\",\";";
if (strpos($content, $old3) !== false) {
    $content = str_replace($old3, $new3, $content);
    $changes++;
    echo "Change 3 applied: Trx_Land_Detail uses seqTrx<br>";
} else {
    // Try without spaces
    $old3b = "\$sqlinslanddet.=\$rowtmpbridge['DP_Detail_Code'].\"','\$rowdpcol['Col_Name1'],\".\$seq.\",";
    if (strpos($content, $old3b) !== false) {
        echo "Change 3 variant found — manual review needed<br>";
    } else {
        echo "Change 3 NOT FOUND<br>";
        // Show context around seq in sqlinslanddet
        $pos = strpos($content, '$sqlinslanddet.=$rowtmpbridge[\'DP_Detail_Code\']');
        if ($pos !== false) {
            echo "Context: " . htmlspecialchars(substr($content, $pos, 150)) . "<br>";
        }
    }
}

// ---- Change 4: use $seqTrx in Trx_Land_Attach seqn field ----
$old4 = "\$sqlinslandatt.=\$rowtmpbridge['DP_Detail_Code'].\"',\".\$seq.\",'\". \$colname.\"',1,'\". \$ndcgrp.\"','-','\";";
$new4 = "\$sqlinslandatt.=\$rowtmpbridge['DP_Detail_Code'].\"',\".\$seqTrx.\",'\". \$colname.\"',1,'\". \$ndcgrp.\"','-','\";";
if (strpos($content, $old4) !== false) {
    $content = str_replace($old4, $new4, $content);
    $changes++;
    echo "Change 4 applied: Trx_Land_Attach uses seqTrx<br>";
} else {
    $pos = strpos($content, '$sqlinslandatt.=$rowtmpbridge[\'DP_Detail_Code\']');
    if ($pos !== false) {
        echo "Change 4 NOT FOUND. Context: " . htmlspecialchars(substr($content, $pos, 150)) . "<br>";
    } else {
        echo "Change 4 NOT FOUND<br>";
    }
}

// ---- Change 5: add file logging to Trx_Land_Detail catch block ----
$old5 = "array_push(\$skippedfolder,\$idfolder);\r\n\t\t\t\t\t\t\t\t\t\t\t\t\t\t\$errordef[\$idfolder]['errorheader']='Error : '.\$e->getMessage().\" -- QRY = \".\$sqlinslanddet;\r\n\t\t\t\t\t\t\t\t\t\t\t\t\t}";
$new5 = "array_push(\$skippedfolder,\$idfolder);\r\n\t\t\t\t\t\t\t\t\t\t\t\t\t\t\$errordef[\$idfolder]['errorheader']='Error : '.\$e->getMessage().\" -- QRY = \".\$sqlinslanddet;\r\n\t\t\t\t\t\t\t\t\t\t\t\t\t\tfile_put_contents(\"uploads/trx_land_error.txt\", \"Trx_Land_Detail err seqTrx={\$seqTrx}: \".\$e->getMessage().\"\\nSQL: \".\$sqlinslanddet.\"\\n\", FILE_APPEND | LOCK_EX);\r\n\t\t\t\t\t\t\t\t\t\t\t\t\t}";
if (strpos($content, $old5) !== false) {
    $content = str_replace($old5, $new5, $content);
    $changes++;
    echo "Change 5 applied: Trx_Land_Detail catch now logs to file<br>";
} else {
    echo "Change 5 NOT FOUND (Trx_Land_Detail catch)<br>";
}

// ---- Change 6: add file logging to Trx_Land_Attach catch block ----
$old6 = "array_push(\$skippedfolder,\$idfolder);\r\n\t\t\t\t\t\t\t\t\t\t\t\t\t\$errordef[\$idfolder]['errorheader']='Error : '.\$e->getMessage().\" -- QRY = \".\$sqlinslandatt;\r\n\t\t\t\t\t\t\t\t\t\t\t\t}";
$new6 = "array_push(\$skippedfolder,\$idfolder);\r\n\t\t\t\t\t\t\t\t\t\t\t\t\t\$errordef[\$idfolder]['errorheader']='Error : '.\$e->getMessage().\" -- QRY = \".\$sqlinslandatt;\r\n\t\t\t\t\t\t\t\t\t\t\t\t\tfile_put_contents(\"uploads/trx_land_error.txt\", \"Trx_Land_Attach err seqTrx={\$seqTrx}: \".\$e->getMessage().\"\\nSQL: \".\$sqlinslandatt.\"\\n\", FILE_APPEND | LOCK_EX);\r\n\t\t\t\t\t\t\t\t\t\t\t\t}";
if (strpos($content, $old6) !== false) {
    $content = str_replace($old6, $new6, $content);
    $changes++;
    echo "Change 6 applied: Trx_Land_Attach catch now logs to file<br>";
} else {
    echo "Change 6 NOT FOUND (Trx_Land_Attach catch)<br>";
}

if ($changes > 0) {
    file_put_contents($file, $content);
    echo "<br><b>File saved. $changes change(s) applied.</b><br>";
    echo "<b>Check uploads/trx_land_error.txt after next upload for any Trx insert failures.</b><br>";
} else {
    echo "<br><b>No changes applied — all patterns not found. Manual inspection needed.</b><br>";
}

echo "<br>Done. Delete this file after use: apply_seqtrx_patch.php";
