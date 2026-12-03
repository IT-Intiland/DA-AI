<?php
// Restore deleted files: lists every deleted attachment (Trx_Land_Attach.Sts_Record='X') of TNH and PRB,
// lets the user tick the files to bring back, and posts them to restore.php (action 'restorefiles').
// Open via index.php?pg=datarestorefile

$esc=function($v){ return htmlspecialchars((string)$v,ENT_QUOTES,'UTF-8'); };

// attachment root (same source the app uses to serve files) -> used to show whether the file is still in DELETED_FILE
$cfg=runSQL_srv_amecs("SELECT File_Path FROM [DILD_MASTER].[dbo].[ST_General_Config] WHERE (App_Code = '$app_name')")->fetch(PDO::FETCH_ASSOC);
$attachRoot=rtrim(str_replace('/','\\',(string)$cfg['File_Path']),'\\');

$sql="select a.Doc_Type,a.Land_Folder,a.DP_Group_Code,a.DP_Detail_Code,a.Detail_Seqn,a.Attach_Seqn,a.File_Path,a.Attach_File_Name,a.File_Ext,a.UU,a.DTU,h.Sts_Record as Header_Sts ";
$sql.="from Trx_Land_Attach a left join Trx_Land_Header h on h.Doc_Type=a.Doc_Type and h.Land_Folder=a.Land_Folder ";
$sql.="where a.Sts_Record='X' and a.Doc_Type in ('TNH','PRB') and isnull(h.Sts_Record,'X')<>'Z' ";
$sql.="order by a.DTU desc, a.Doc_Type, a.Land_Folder, a.DP_Group_Code, a.DP_Detail_Code, a.Detail_Seqn";
$rows=runSQL_srv_amecs($sql)->fetchAll(PDO::FETCH_ASSOC);
// cost center = 2nd segment of the stored path: \DA\{CC}\{DocType}\{Folder}\
$ccList=array();
foreach($rows as $i=>$r){
	$seg=explode('\\',trim(str_replace('/','\\',(string)$r['File_Path']),'\\'));
	$rows[$i]['CC']=(isset($seg[0]) && strcasecmp($seg[0],'DA')===0 && isset($seg[1])) ? $seg[1] : '-';
	$ccList[$rows[$i]['CC']]=$rows[$i]['CC'];
}
sort($ccList);
?>
<!-- Content Header (Page header) -->
<div class="content-header">
  <div class="container-fluid">
	<div class="row mb-2">
	  <div class="col-sm-8">
		<h1 class="m-0">Restore Deleted Files</h1>
	  </div>
	</div>
  </div>
</div>

<section class="content">
  <div class="container-fluid">
	<div class="row">
	  <div class="col-12">
		<div class="card">
		  <div class="card-header">
			<h3 class="card-title">Deleted files (Land Certificate &amp; Permit/BP)</h3>
		  </div>
		  <div class="card-body">
			<div class="form-group row d-flex justify-content-start w-100">
			  <label for="rfDocType" class="col-sm-2 col-form-label text-right">Document :</label>
			  <div class="col-sm-3">
				<select class="form-control" id="rfDocType">
				  <option value="">All</option>
				  <option value="TNH">Land Certificate (TNH)</option>
				  <option value="PRB">Permit/BP (PRB)</option>
				</select>
			  </div>
			  <label for="rfCC" class="col-sm-2 col-form-label text-right">Cost Center :</label>
			  <div class="col-sm-3">
				<select class="form-control" id="rfCC">
				  <option value="">All</option>
				  <?php foreach($ccList as $cc){ echo '<option value="'.$esc($cc).'">'.$esc($cc).'</option>'; } ?>
				</select>
			  </div>
			</div>
			<div class="form-group row d-flex justify-content-start w-100">
			  <div class="col-sm-10 offset-sm-2">
				<button type="button" class="btn btn-success" id="rfRestoreSelected"><i class="fas fa-arrow-up"></i> Restore Selected</button>
				<span class="ml-2 text-muted" id="rfSelCount">0 selected</span>
			  </div>
			</div>
			<div class="table-responsive" style="width:100%;overflow-x:auto;background-color:#FFF;">
			  <table id="rfTable" style="width:100%;" class="display table table-sm table-bordered table-striped table-hover">
				<thead>
				  <tr class="text-center align-middle">
					<th style="width:30px;"><input type="checkbox" id="rfCheckAll" title="Select all (filtered)"></th>
					<th style="width:40px;">No</th>
					<th>Cost Center</th>
					<th>Doc</th>
					<th>ID</th>
					<th>Group</th>
					<th>Detail</th>
					<th>Seqn</th>
					<th>File</th>
					<th>Deleted By</th>
					<th>Deleted On</th>
					<th>Folder</th>
					<th>File Location</th>
					<th>View</th>
				  </tr>
				</thead>
				<tbody>
				<?php foreach($rows as $r){
					$rel='\\'.trim(str_replace('/','\\',(string)$r['File_Path']),'\\');
					$ext=($r['File_Ext']!=='' && $r['File_Ext']!==null) ? '.'.$r['File_Ext'] : '';
					$fname=$r['Attach_File_Name'].$ext;
					$fnameAlt=str_replace('/','-', (string)$r['Attach_File_Name']).$ext;
					$loc='-'; $locClass='secondary';
					if($attachRoot!=='' && stripos($rel.'\\','\\DA\\')===0){
						$delDir=$attachRoot.'\\DA\\DELETED_FILE\\'.substr($rel,4);
						$origDir=$attachRoot.$rel;
						if(is_file($delDir.'\\'.$fname) || is_file($delDir.'\\'.$fnameAlt)){ $loc='In DELETED_FILE'; $locClass='success'; }
						else if(is_file($origDir.'\\'.$fname) || is_file($origDir.'\\'.$fnameAlt)){ $loc='In original folder'; $locClass='info'; }
						else{ $loc='Not found'; $locClass='danger'; }
					}
					$key=implode(';',array($r['Doc_Type'],$r['Land_Folder'],$r['DP_Group_Code'],$r['DP_Detail_Code'],(int)$r['Detail_Seqn'],(int)$r['Attach_Seqn']));
					$dtu=$r['DTU'] ? date('d-M-Y H:i',strtotime((string)$r['DTU'])) : '';
					$folderDeleted=($r['Header_Sts']!=='A');
				?>
				  <tr>
					<td class="text-center"><input type="checkbox" class="rfchk" value="<?php echo $esc($key);?>"></td>
					<td class="text-center"></td>
					<td class="text-center"><?php echo $esc($r['CC']);?></td>
					<td class="text-center"><?php echo $esc($r['Doc_Type']);?></td>
					<td><?php echo $esc($r['Land_Folder']);?></td>
					<td class="text-center"><?php echo $esc($r['DP_Group_Code']);?></td>
					<td class="text-center"><?php echo $esc($r['DP_Detail_Code']);?></td>
					<td class="text-center"><?php echo (int)$r['Detail_Seqn'];?></td>
					<td class="text-left"><?php echo $esc($fname);?></td>
					<td class="text-center"><?php echo $esc($r['UU']);?></td>
					<td class="text-center" data-order="<?php echo $r['DTU'] ? date('YmdHis',strtotime((string)$r['DTU'])) : '';?>"><?php echo $esc($dtu);?></td>
					<td class="text-center"><?php echo $folderDeleted ? '<span class="badge badge-warning" title="Folder is deleted; it will be reactivated">Deleted</span>' : '<span class="badge badge-light">Active</span>';?></td>
					<td class="text-center"><span class="badge badge-<?php echo $locClass;?>"><?php echo $esc($loc);?></span></td>
					<td class="text-center">
					<?php if($locClass==='danger' || $locClass==='secondary'){ ?>
						<button type="button" class="btn btn-default btn-sm" disabled title="File not found"><i class="fas fa-eye-slash"></i></button>
					<?php } else { ?>
						<button type="button" class="btn btn-default btn-sm rfview" data-url="viewdeletedfile.php?key=<?php echo rawurlencode($key);?>" data-name="<?php echo $esc($fname);?>" data-ext="<?php echo $esc(strtolower((string)$r['File_Ext']));?>" title="View file"><i class="fas fa-eye"></i></button>
					<?php } ?>
					</td>
				  </tr>
				<?php } ?>
				</tbody>
			  </table>
			</div>
		  </div>
		</div>
	  </div>
	</div>
  </div>
</section>

<div class="modal fade" id="rfViewModal" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog modal-xl modal-dialog-scrollable" role="document">
	<div class="modal-content">
	  <div class="modal-header">
		<h5 class="modal-title" id="rfViewTitle">View file</h5>
		<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
	  </div>
	  <div class="modal-body p-0" style="height:75vh;">
		<iframe id="rfViewFrame" style="width:100%;height:100%;border:0;" title="File preview"></iframe>
		<div id="rfViewNoPreview" class="p-4 text-center" style="display:none;">
		  <p>Preview is not available for this file type.</p>
		  <a id="rfViewDownload" class="btn btn-primary" href="#"><i class="fas fa-download"></i> Download</a>
		</div>
	  </div>
	</div>
  </div>
</div>

<script>
// index.php loads jQuery/DataTables/bootbox after the page content, so wait for load
window.addEventListener('load', function(){
	var $ = window.jQuery;
	if(!$){ return; }
	var dt = ($.fn.DataTable) ? $('#rfTable').DataTable({
		order: [[10,'desc']],
		pageLength: 10,
		lengthMenu: [10, 25, 50, 100],
		searching: true,
		paging: true,
		columnDefs: [{ orderable:false, searchable:false, targets:[0,1,-1] }]
	}) : null;
	// running number: follows the current sort/filter and continues across pages
	if(dt){
		dt.on('order.dt search.dt draw.dt', function(){
			var start = dt.page.info().start;
			dt.column(1, {search:'applied', order:'applied', page:'current'}).nodes().each(function(cell, i){
				cell.textContent = start + i + 1;
			});
		}).draw();
	}

	function checked(){
		return dt ? dt.$('.rfchk:checked') : $('#rfTable .rfchk:checked');
	}
	function updateCount(){
		$('#rfSelCount').text(checked().length+' selected');
	}
	$('#rfDocType').on('change', function(){
		if(dt){ dt.column(3).search(this.value ? '^'+this.value+'$' : '', true, false).draw(); }
		$('#rfCheckAll').prop('checked', false);
	});
	$('#rfCC').on('change', function(){
		if(dt){ dt.column(2).search(this.value ? '^'+$.fn.dataTable.util.escapeRegex(this.value)+'$' : '', true, false).draw(); }
		$('#rfCheckAll').prop('checked', false);
	});
	$('#rfCheckAll').on('change', function(){
		var on=this.checked;
		var nodes = dt ? dt.rows({search:'applied'}).nodes().to$().find('.rfchk') : $('#rfTable .rfchk');
		nodes.prop('checked', on);
		updateCount();
	});
	$('#rfTable').on('change', '.rfchk', updateCount);

	// View in a popup (delegated: rows on other pages of the DataTable are not in the DOM)
	var previewable = ['pdf','jpg','jpeg','png','gif','bmp','webp','txt'];
	$('#rfTable').on('click', '.rfview', function(){
		var url=$(this).data('url'), name=$(this).data('name'), ext=String($(this).data('ext')||'').toLowerCase();
		$('#rfViewTitle').text(name);
		if(previewable.indexOf(ext)>=0){
			$('#rfViewNoPreview').hide();
			$('#rfViewFrame').show().attr('src', url);
		}
		else{
			$('#rfViewFrame').hide().attr('src', 'about:blank');
			$('#rfViewDownload').attr('href', url);
			$('#rfViewNoPreview').show();
		}
		$('#rfViewModal').modal('show');
	});
	$('#rfViewModal').on('hidden.bs.modal', function(){
		$('#rfViewFrame').attr('src', 'about:blank'); // stop loading / free the file
	});

	$('#rfRestoreSelected').on('click', function(){
		var keys = checked().map(function(){ return this.value; }).get();
		if(keys.length===0){
			bootbox.alert({ title:'Informasi', message:'Pilih file yang akan direstore.' });
			return;
		}
		bootbox.confirm({
			title: 'Peringatan!',
			message: 'Restore '+keys.length+' file? File akan dikembalikan ke folder asalnya. Folder yang masih terhapus akan diaktifkan kembali.',
			buttons: { confirm:{ label:'Ya', className:'btn-success' }, cancel:{ label:'Tidak', className:'btn-danger' } },
			callback: function(result){
				if(result!==true){ return; }
				$.ajax({
					url: 'restore.php',
					type: 'post',
					data: { savedata:'restorefiles', param: keys },
					success: function(response){
						bootbox.alert({ title:'Informasi', message: $('<div>').text(response).html(), callback:function(){ location.reload(); } });
					},
					error: function(xhr){
						bootbox.alert({ title:'Error', message: $('<div>').text(xhr.responseText || 'Request gagal').html() });
					}
				});
			}
		});
	});
});
</script>
