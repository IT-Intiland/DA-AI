<html>
<head>
	<script>
		function toUnicodeVariant(str, variant, flags) {
		    const offsets = {
		        m: [0x1d670, 0x1d7f6],
		        b: [0x1d400, 0x1d7ce],
		        i: [0x1d434, 0x00030],
		        bi: [0x1d468, 0x00030],
		        c: [0x1d49c, 0x00030],
		        bc: [0x1d4d0, 0x00030],
		        g: [0x1d504, 0x00030],
		        d: [0x1d538, 0x1d7d8],
		        bg: [0x1d56c, 0x00030],
		        s: [0x1d5a0, 0x1d7e2],
		        bs: [0x1d5d4, 0x1d7ec],
		        is: [0x1d608, 0x00030],
		        bis: [0x1d63c, 0x00030],
		        o: [0x24B6, 0x2460],
		        p: [0x249C, 0x2474],
		        w: [0xff21, 0xff10],
		        u: [0x2090, 0xff10]
		    }
		    const variantOffsets = {
		        'monospace': 'm',
				'bold': 'b',
		        'italic': 'i',
				'bold italic': 'bi',
		        'script': 'c',
				'bold script': 'bc',
		        'gothic': 'g',
				'gothic bold': 'bg',
		        'doublestruck': 'd',
				'sans': 's',
		        'bold sans': 'bs',
				'italic sans': 'is',
		        'bold italic sans': 'bis',
				'parenthesis': 'p',
		        'circled': 'o',
				'fullwidth': 'w'
		    }
		    // special characters (absolute values)
		    var special = {
		        m: {
				    ' ': 0x2000,
		            '-': 0x2013
				},
		        i: {
				    'h': 0x210e
		        },
		        g: {
				    'C': 0x212d,
		            'H': 0x210c,
				    'I': 0x2111,
		            'R': 0x211c,
				    'Z': 0x2128
		        },
		        o: {
				    '0': 0x24EA,
		            '1': 0x2460,
				    '2': 0x2461,
		            '3': 0x2462,
				    '4': 0x2463,
		            '5': 0x2464,
				    '6': 0x2465,
		            '7': 0x2466,
				    '8': 0x2467,
		            '9': 0x2468,
				},
		        p: {},
		        w: {}
		    }
		    //support for parenthesized latin letters small cases 
		    for (var i = 97; i <= 122; i++) {
		        special.p[String.fromCharCode(i)] = 0x249C + (i - 97)
		    }
		    //support for full width latin letters small cases 
		    for (var i = 97; i <= 122; i++) {
				special.w[String.fromCharCode(i)] = 0xff41 + (i - 97)
		    }
		    const chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz';
		    const numbers = '0123456789';
		    var getType = function (variant) {
		        if (variantOffsets[variant]) return variantOffsets[variant]
				if (offsets[variant]) return variant;
		        return 'm'; //monospace as default
		    }
		    var getFlag = function (flag, flags) {
				if (!flags) return false
		        return flags.split(',').indexOf(flag) > -1
		    }
		    var type = getType(variant);
		    var underline = getFlag('underline', flags);
		    var strike = getFlag('strike', flags);
		    var result = '';
		    for (var k of str) {
		        let index
				let c = k
		        if (special[type] && special[type][c]) c = String.fromCodePoint(special[type][c])
				if (type && (index = chars.indexOf(c)) > -1) {
		            result += String.fromCodePoint(index + offsets[type][0])
		        } else if (type && (index = numbers.indexOf(c)) > -1) {
				    result += String.fromCodePoint(index + offsets[type][1])
		        } else {
				    result += c
		        }
		        if (underline) result += '\u0332' // add combining underline
				if (strike) result += '\u0336' // add combining strike
		    }
		    return result
		}
	</script>
</head>
<body>
<?php require_once __DIR__ . '/../env.php'; 
include '../conn.php';
include("phpmailer/class.phpmailer.php");
include("phpmailer/class.smtp.php");
date_default_timezone_set('Asia/Jakarta');

$_SESSION["email_name_star"]=env('MAIL_FROM_NAME');
$_SESSION["email_host"]=env('MAIL_HOST');
$_SESSION["email_user_star"]=env('MAIL_USER');
$_SESSION["email_pass_star"]=env('MAIL_PASS');
$_SESSION["email_smtp"]=env('MAIL_SECURE');
$_SESSION["email_port"]=env('MAIL_PORT');

$Subject="[DA Admin Dev]";
$mail = new PHPMailer;
$mail->From = $_SESSION["email_user_star"];
$mail->FromName = $_SESSION["email_name_star"];
$mail->Subject = $Subject;
$mail->isSMTP();
$mail->Host = $_SESSION["email_host"];
$mail->SMTPSecure = $_SESSION["email_smtp"];
$mail->Port = $_SESSION["email_port"];
$mail->Username = $_SESSION["email_user_star"];
$mail->Password = $_SESSION["email_pass_star"];
$mail->AltBody = "To view the message, please use an HTML compatible email viewer";
$mail->IsHTML(true);

// Query data
$EC_Owner = 'ID01';
$PC_Owner = 'ID01001';
$CC_Owner = 'ID01001710';
$Class_CC_Owner = '1';

$stmt_get_body_email = "SELECT * FROM [dbo].[DA_Fn_Reminder_List]('$EC_Owner' , '$PC_Owner', '$CC_Owner', '$Class_CC_Owner')";
$query_get_body_email = sqlsrv_query($conn, $stmt_get_body_email);

// Group rows by email
$emailRows = [];
$no = 1;
while ($result_get_body_email = sqlsrv_fetch_array($query_get_body_email)) {
    $Apv_User_Email = $result_get_body_email['Apv_User_Email'];
    foreach (explode(';', $Apv_User_Email) as $recipient) {
        $recipient = strtolower(trim($recipient));
        if ($recipient !== '') {
            if (!isset($emailRows[$recipient])) $emailRows[$recipient] = [];
            $emailRows[$recipient][] = [
                'no' => $no++,
                'Land_Folder' => $result_get_body_email['Land_Folder'],
                'Land_EC_Loc' => $result_get_body_email['Land_EC_Loc'],
                'Land_Level' => $result_get_body_email['Land_Level'],
                'Land_Blok' => $result_get_body_email['Land_Blok'],
                'Land_Area' => $result_get_body_email['Land_Area'],
                'Doc_Number' => $result_get_body_email['Doc_Number'],
                'Land_PC_Loc_Name' => $result_get_body_email['Land_PC_Loc_Name'],
                'Expired_Date' => $result_get_body_email['Expired_Date']->format('d-M-Y')
            ];
        }
    }
}

// Send one email per user
foreach ($emailRows as $recipient => $rows) {
    $mail->ClearAddresses();
    $mail->addAddress($recipient);
	$sup = "(m<sup>2</sup>)";
    $emailBody = '<h3>Berikut adalah daftar dokumen perizinan dan sertifikat tanah yang akan jatuh tempo dalam waktu 1 tahun ke depan/sudah jatuh tempo :</h3>';
    $emailBody .= '<table border="1" cellpadding="6" cellspacing="0" style="border-collapse:collapse;font-family:Arial;font-size:13px;">';
    $emailBody .= '<tr style="background:#f2f2f2;">
        <th>No</th>
        <th>ID Dokumen</th>
        <th>Location</th>
        <th>Tipe Dokumen</th>
        <th>Unit/Blok</th>
        <th>Nomor Dokumen</th>
        <th>PT</th>
        <th>Tanggal Jatuh Tempo</th>
        <th>Luas' . $sup . '</th>
    </tr>';
	
	$no = 1; 
    foreach ($rows as $row) {
		$docNumber = !empty($row['Doc_Number']) ? $row['Doc_Number'] : '-';
        $emailBody .= '<tr>
            <td class="text-center">' . htmlspecialchars($no++) . '</td>
            <td>' . htmlspecialchars((string)$row['Land_Folder']) . '</td>
            <td>' . htmlspecialchars((string)$row['Land_EC_Loc']) . '</td>
            <td>' . htmlspecialchars((string)$row['Land_Level']) . '</td>
            <td>' . htmlspecialchars((string)$row['Land_Blok']) . '</td>
            <td>' . htmlspecialchars($docNumber) . '</td>
            <td>' . htmlspecialchars((string)$row['Land_PC_Loc_Name']) . '</td>
            <td>' . htmlspecialchars((string)$row['Expired_Date']) . '</td>
            <td>' . htmlspecialchars((string)$row['Land_Area']) . '</td>
        </tr>';
    }
    $emailBody .= '</table>';
    $mail->Body = $emailBody;

    if ($mail->send()) {
        $successEmails[] = $recipient;
    } else {
        $failedEmails[] = $recipient . ' (' . $mail->ErrorInfo . ')';
    }
    $mail->ClearAddresses();
    $mail->ClearAttachments();
}
?>
</body>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
window.onload = function() {
    <?php if (!empty($successEmails)) { ?>
        Swal.fire({
            icon: 'success',
            title: 'Email Sent!',
            html: 'Successfully sent to:<br><b><?php echo implode('<br>', $successEmails); ?></b>',
            confirmButtonText: 'OK',
            allowOutsideClick: false
        }).then(function() {
            window.location.href = '../index.php?pg=test_email';
        });
    <?php } ?>
    <?php if (!empty($failedEmails)) { ?>
        Swal.fire({
            icon: 'error',
            title: 'Email Failed!',
            html: 'Failed to send to:<br><b><?php echo implode('<br>', $failedEmails); ?></b>',
            confirmButtonText: 'OK',
            allowOutsideClick: false
        }).then(function() {
            window.location.href = '../index.php?pg=test_email';
        });
    <?php } ?>
};
</script>
</html>