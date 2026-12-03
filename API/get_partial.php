<?php
include_once '../conn.php';

$folder = isset($_POST['folder']) ? $_POST['folder'] : '';

if (!$folder) {
    echo "No folder specified.";
    exit;
}
$usercc = $_SESSION['usercc'] ?? '';
$ec = substr($usercc, 0, 4);
$pc = substr($usercc, 0, 7);
$userclasscc = $_SESSION['usercc_class'] ?? '';

$sql="SELECT Doc_Type,Land_Folder,DP_Group_Code,DP_Detail_Code,DP_Attach,Flow_Type, ";
$sql.="Col_Name1,Land_Detail_Seqn,Jenis,Detail,Document_Number,Keterangan, ";
$sql.="convert(varchar,Tanggal_Terbit,105) as Tanggal_Terbit,convert(varchar,Tanggal_Expired,105) as Tanggal_Expired, ";
$sql.="Luasan,Land_Doc_Auth,File_Path,Attach_Desc,Attach_File_Name,File_Ext,Full_File_Path,Sts_Record ";
$sql.="FROM [dbo].[DA_Fn_View_Detail] (?, ?, ?, ?, ?, ?) where Sts_Record='A'";
$params = ['TNH', $folder, $ec, $pc, $usercc, $userclasscc];
$stmt = sqlsrv_query($conn, $sql, $params);

if ($stmt === false) {
    echo "Query error.";
    exit;
}

$no = 1;
echo "<div class='table-responsive' style='width: 100%;overflow-x: scroll;white-space: nowrap;background-color:#FFF;'><br>";
echo "<table id='partial_table' style='width: 100%;' class='display table table-sm table-bordered table-striped table-hover'>";
echo "<thead class='text-center align-middle'><tr>";
echo "<th>No</th>";
echo "<th>Land Folder</th>";
echo "<th>Jenis</th>";
echo "<th>Detail</th>";
echo "<th>Document Number</th>";
echo "<th>Keterangan</th>";
echo "<th>Tanggal Terbit</th>";
echo "<th>Tanggal Expired</th>";
echo "<th>Luasan</th>";
echo "<th>Attachment</th>";
echo "<th>Action&nbsp;<input type='checkbox' id='selectAllFile'></th>";
echo "</tr></thead><tbody>";
echo "</div>";

while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
    $Land_Folder          = $row['Land_Folder'];
    $Jenis                = $row['Jenis'];
    $Detail               = $row['Detail'];
    $Document_Number      = ($row['Document_Number'] == "") ? "-" : $row['Document_Number'];
    $Keterangan           = ($row['Keterangan'] == "")       ? "-" : $row['Keterangan'];
    $get_get_date         = ($row['Tanggal_Terbit'] == "")   ? "-" : $row['Tanggal_Terbit'];
    $get_get_date2        = ($row['Tanggal_Expired'] == "")  ? "-" : $row['Tanggal_Expired'];
    $Luasan               = $row['Luasan'] + 0;
    $DP_Group_Code_partial  = $row['DP_Group_Code'];
    $Col_Name1_partial      = $row['Col_Name1'];
    $DP_Detail_Code_partial = $row['DP_Detail_Code'];
    $Detail_Seqn_partial    = $row['Land_Detail_Seqn'];

    $pdfUrl     = str_replace('/', '\\', (string)$row['Full_File_Path']);
    $attachment = $row['Attach_File_Name'];

    if ($pdfUrl && $attachment) {
        $attachmentTd = "<a href='" . $pdfUrl . "' target='_blank' rel='noopener noreferrer'>" . htmlspecialchars($attachment) . "</a>";
    } else {
        $attachmentTd = htmlspecialchars($attachment);
    }

    // Unique per-row uid using row number (guaranteed unique within this render)
    $partial_row_uid = $folder . "|" . $no . "|" . $DP_Group_Code_partial . "|" . $DP_Detail_Code_partial . "|" . $Detail_Seqn_partial;

    echo "<tr>";
    echo "<td class='text-center align-middle no'>" . $no . "</td>";
    echo "<td class='text-center align-middle Land_Folder'>" . $Land_Folder . "</td>";
    echo "<td class='align-middle Jenis'>" . $Jenis . "</td>";
    echo "<td class='align-middle Detail'>" . $Detail . "</td>";
    echo "<td class='align-middle Document_Number'>" . $Document_Number . "</td>";
    echo "<td class='align-middle Keterangan'>" . $Keterangan . "</td>";
    echo "<td class='text-center align-middle Tanggal_Terbit'>" . $get_get_date . "</td>";
    echo "<td class='text-center align-middle Tanggal_Expired'>" . $get_get_date2 . "</td>";
    echo "<td class='align-middle Luasan'>" . $Luasan . "</td>";
    echo "<td class='align-middle Attachment'>" . $attachmentTd . "</td>";
    echo "<td class='text-center align-middle'>";
    echo "<input type='checkbox' class='get_summary'>";
    echo "<input type='hidden' class='DP_Group_Code_partial' value='" . $DP_Group_Code_partial . "'>";
    echo "<input type='hidden' class='Col_Name1_partial' value='" . $Col_Name1_partial . "'>";
    echo "<input type='hidden' class='DP_Detail_Code_partial' value='" . $DP_Detail_Code_partial . "'>";
    echo "<input type='hidden' class='Detail_Seqn_partial' value='" . $Detail_Seqn_partial . "'>";
    echo "<input type='hidden' class='partial_row_uid' value='" . htmlspecialchars($partial_row_uid, ENT_QUOTES) . "'>";
    echo "</td>";
    echo "</tr>";

    $no++;
}
echo "</tbody></table>";
?>
<script>
$(function() {
    function getPartialRowKey($tr) {
        return $.trim($tr.find('.partial_row_uid').val() || '');
    }

    function syncSelectAllFile() {
        var total   = $('.get_summary').length;
        var checked = $('.get_summary:checked').length;

        $('#selectAllFile')
            .prop('checked',       total > 0 && checked === total)
            .prop('indeterminate', checked > 0 && checked < total);
    }

    // Restore checked state from localStorage
// Read which rowKeys are actually currently in the summary table
var summaryKeys = {};
window.parent.$('#lend_create_summary').find('.row_key_partial').each(function() {
    var k = $.trim($(this).val() || '');
    if (k) summaryKeys[k] = true;
});

// Restore checkboxes based on what is actually in summary, not localStorage
$('.get_summary').each(function() {
    var key = getPartialRowKey($(this).closest('tr'));
    $(this).prop('checked', !!summaryKeys[key]);
});

// Re-sync localStorage to match actual summary state
var freshMap = {};
$('.get_summary').each(function() {
    var key = getPartialRowKey($(this).closest('tr'));
    if (summaryKeys[key]) {
        freshMap[key] = true;
    }
});
localStorage.setItem('checkedRows', JSON.stringify(freshMap));
    syncSelectAllFile();

    // Per-row checkbox change
    $(document).off('change.get_summary').on('change.get_summary', '.get_summary', function() {
        var $tr = $(this).closest('tr');
        var key  = getPartialRowKey($tr);
        var map  = JSON.parse(localStorage.getItem('checkedRows') || '{}');

        map[key] = this.checked;
        localStorage.setItem('checkedRows', JSON.stringify(map));

        var row = {
            rowKey:               key,
            partial_row_uid:      key,
            Land_Folder:          $.trim($tr.find('.Land_Folder').text()),
            Jenis:                $.trim($tr.find('.Jenis').text()),
            Detail:               $.trim($tr.find('.Detail').text()),
            Document_Number:      $.trim($tr.find('.Document_Number').text()),
            Keterangan:           $.trim($tr.find('.Keterangan').text()),
            Tanggal_Terbit:       $.trim($tr.find('.Tanggal_Terbit').text()),
            Tanggal_Expired:      $.trim($tr.find('.Tanggal_Expired').text()),
            Luasan:               $.trim($tr.find('.Luasan').text()),
            Attachment:           $tr.find('.Attachment').html() || $tr.find('.Attachment').text(),
            DP_Group_Code_partial:  $.trim($tr.find('.DP_Group_Code_partial').val()),
            Col_Name1_partial:      $.trim($tr.find('.Col_Name1_partial').val()),
            DP_Detail_Code_partial: $.trim($tr.find('.DP_Detail_Code_partial').val()),
            Detail_Seqn_partial:    $.trim($tr.find('.Detail_Seqn_partial').val()),
            checked: this.checked
        };

        window.parent.$(window.parent.document).trigger('partialSummarySelected', [row]);
        syncSelectAllFile();
    });

    // Select All checkbox
    $(document).off('change.selectAllFile').on('change.selectAllFile', '#selectAllFile', function() {
        var isChecked = this.checked;
        $('.get_summary').prop('checked', isChecked).trigger('change');
    });
});
</script>