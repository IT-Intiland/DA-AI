<style>
	#sli-table thead th { text-align: center; white-space: nowrap; }
	#sli-table td { vertical-align: middle; text-align: center; }
	.sli-code { font-family: Consolas, "Courier New", monospace; font-weight: 700; letter-spacing: .06em; color: #1f4e9c; }
	.badge-soft-success { background: #e3f6ec; color: #1a8f52; }
	.badge-soft-secondary { background: #eceff3; color: #5b6673; }
	.badge-soft-danger { background: #fde8ea; color: #c62d3d; }
	.badge-soft-success, .badge-soft-secondary, .badge-soft-danger { font-weight: 600; padding: .35em .65em; border-radius: 2rem; }
	.sli-toolbar { display: flex; flex-wrap: wrap; align-items: flex-end; gap: .75rem 1rem; padding: .75rem 1rem; margin-bottom: .75rem; background: #f6f8fa; border: 1px solid #e6eaef; border-radius: .6rem; }
	.sli-toolbar-title { align-self: center; font-size: .8rem; font-weight: 700; text-transform: uppercase; letter-spacing: .05em; color: #5b6673; }
	.d-contents { display: contents; }
	.sli-flt label { display: block; margin: 0 0 .15rem; font-size: .7rem; font-weight: 600; text-transform: uppercase; letter-spacing: .04em; color: #8a94a1; }
	.sli-flt { width: 12rem; }
	.sli-flt .select2-container--bootstrap4 .select2-selection--single { height: 34px; min-height: 0; border-radius: .4rem; }
	.sli-flt .select2-container--bootstrap4 .select2-selection--single .select2-selection__rendered { line-height: 32px; padding: 0 1.75rem 0 .6rem; font-size: .875rem; }
	.sli-flt .select2-container--bootstrap4 .select2-selection--single .select2-selection__placeholder { line-height: 32px; }
	.sli-flt .select2-container--bootstrap4 .select2-selection--single .select2-selection__clear { position: absolute; right: 1.6rem; top: 50%; transform: translateY(-50%); margin: 0; float: none; }
	.sli-flt .select2-container--bootstrap4 .select2-selection--single .select2-selection__arrow { height: 32px; top: 0; }
	.sli-reset { align-self: flex-end; color: #6c7783; }
	.sli-toolbar .btn-success { font-weight: 600; border-radius: .45rem; padding: .4rem 1rem; box-shadow: 0 .15rem .4rem rgba(40,167,69,.25); }
	/* Check button lives inside the field, on the right, as a soft pill */
	#sliModal .sli-field { position: relative; }
	#sliModal .sli-field #sli-f-sli { padding-left: 7rem; padding-right: 7rem; } /* symmetric so the centred code stays centred */
	#sliModal #sliCheck { position: absolute; top: 50%; right: .5rem; transform: translateY(-50%); display: inline-flex; align-items: center; gap: .35rem; height: calc(100% - 1rem); border: 0; border-radius: 2rem; background: #e8f0fe; color: #1f6feb; font-size: .85rem; font-weight: 600; padding: 0 1rem; transition: background .15s, color .15s; }
	#sliModal #sliCheck i { font-size: .8rem; }
	#sliModal #sliCheck:hover:not(:disabled) { background: #1f6feb; color: #fff; }
	#sliModal #sliCheck:focus { outline: 0; box-shadow: 0 0 0 .15rem rgba(31,111,235,.3); }
	#sliModal #sliCheck:disabled { opacity: .7; cursor: progress; }
	#sliImportModal .modal-content { border: 0; border-radius: .7rem; box-shadow: 0 1rem 3rem rgba(0,0,0,.2); }
	#sliImportModal .modal-header { border-bottom: 1px solid #eef0f3; padding: 1.1rem 1.5rem; }
	#sliImportModal .modal-title { font-weight: 600; }
	#sliImportModal .modal-body { padding: 1.5rem; }
	#sliImportModal .modal-footer { border-top: 1px solid #eef0f3; padding: 1rem 1.5rem; }
	#sliImportModal .btn { border-radius: .45rem; padding-left: 1.2rem; padding-right: 1.2rem; }
	#sliImportModal label { font-size: .8rem; font-weight: 600; color: #5b6673; text-transform: uppercase; letter-spacing: .03em; margin-bottom: .3rem; }
	.sli-imp-note { display: flex; gap: .75rem; align-items: flex-start; background: #eef4ff; color: #2b4a85; border-radius: .5rem; padding: .8rem 1rem; margin-bottom: 1.1rem; font-size: .9rem; }
	.sli-imp-note i { margin-top: .2rem; }
	.sli-imp-stats { display: flex; flex-wrap: wrap; gap: .6rem; margin-bottom: .9rem; }
	.sli-imp-stat { flex: 1 1 8rem; text-align: center; background: #f6f8fa; border: 1px solid #e6eaef; border-radius: .6rem; padding: .6rem .4rem; }
	.sli-imp-stat b { display: block; font-size: 1.5rem; line-height: 1.2; }
	.sli-imp-stat small { text-transform: uppercase; letter-spacing: .04em; font-size: .65rem; color: #8a94a1; }
	.sli-imp-stat.ok b { color: #1a8f52; } .sli-imp-stat.warn b { color: #b7791f; } .sli-imp-stat.bad b { color: #c62d3d; }
	.sli-imp-list { max-height: 11rem; overflow: auto; border: 1px solid #e6eaef; border-radius: .5rem; font-size: .82rem; margin-bottom: .7rem; }
	.sli-imp-list table { width: 100%; margin: 0; }
	.sli-imp-list td, .sli-imp-list th { padding: .3rem .6rem; border-top: 1px solid #f0f2f5; }
	.sli-imp-list th { position: sticky; top: 0; background: #f6f8fa; border-top: 0; font-size: .7rem; text-transform: uppercase; color: #8a94a1; }
	#sliModal .modal-content { border: 0; border-radius: .7rem; box-shadow: 0 1rem 3rem rgba(0,0,0,.2); }
	#sliModal .modal-header { border-bottom: 1px solid #eef0f3; padding: 1.1rem 1.5rem; }
	#sliModal .modal-title { font-weight: 600; display: flex; align-items: center; }
	#sliModal .modal-title .title-icon { width: 2.2rem; height: 2.2rem; border-radius: .5rem; display: inline-flex; align-items: center; justify-content: center; margin-right: .75rem; color: #fff; font-size: .95rem; }
	#sliModal .modal-body { padding: 1.5rem; }
	#sliModal .modal-footer { border-top: 1px solid #eef0f3; padding: 1rem 1.5rem; }
	#sliModal label { font-size: .8rem; font-weight: 600; color: #5b6673; text-transform: uppercase; letter-spacing: .03em; margin-bottom: .3rem; }
	#sliModal .form-control { border-radius: .45rem; }
	#sliModal .btn { border-radius: .45rem; padding-left: 1.2rem; padding-right: 1.2rem; }
	#sliModal #sli-f-sli { font-family: Consolas, "Courier New", monospace; font-size: 1.4rem; letter-spacing: .25em; text-transform: uppercase; text-align: center; font-weight: 700; height: 3.2rem; }
	.sli-parts { display: flex; gap: .5rem; margin-top: .6rem; }
	.sli-part { flex: 1; text-align: center; background: #f6f8fa; border: 1px dashed #cfd6de; border-radius: .5rem; padding: .45rem .25rem; }
	.sli-part small { display: block; font-size: .65rem; text-transform: uppercase; letter-spacing: .05em; color: #8a94a1; }
	.sli-part b { font-family: Consolas, "Courier New", monospace; font-size: 1.1rem; letter-spacing: .1em; color: #1f4e9c; }
	.sli-part.is-empty b { color: #c3c9d1; }
</style>

<div id="sli-page">
	<div class="content-header">
		<div class="container-fluid">
			<div class="row mb-1 align-items-center">
				<div class="col-sm-8">
					<h1 class="m-0">SLI</h1>
					<small class="text-muted">Storage location index: Floor + Cabinet + Drawer + Folder in one code</small>
				</div>
				<div class="col-sm-4">
					<ol class="breadcrumb float-sm-right">
						<li class="breadcrumb-item"><a href="index.php">Home</a></li>
						<li class="breadcrumb-item active">SLI</li>
					</ol>
				</div>
			</div>
		</div>
	</div>

	<section class="content">
		<div class="container-fluid">
			<div class="card">
				<div class="card-header">
					<h3 class="card-title">List of SLI</h3>
				</div>
				<div class="card-body">
					<div class="sli-toolbar">
						<span class="sli-toolbar-title"><i class="fas fa-filter mr-1"></i> Filter</span>
						<span id="sliFilters" class="d-contents"></span>
						<button type="button" class="btn btn-link btn-sm sli-reset" id="sliReset"><i class="fas fa-undo mr-1"></i>Reset</button>
						<span class="ml-auto"></span>
						<button type="button" class="btn btn-outline-secondary sli-import-btn" data-source="550"><i class="fas fa-file-excel mr-1"></i> Import 550</button>
						<button type="button" class="btn btn-outline-secondary sli-import-btn" data-source="710"><i class="fas fa-file-excel mr-1"></i> Import 710</button>
						<button type="button" class="btn btn-danger" id="sliDelSel" style="display:none"><i class="fas fa-trash-alt mr-1"></i> Delete Selected (<span id="sliSelCount">0</span>)</button>
						<button type="button" class="btn btn-success" id="sliAdd" disabled><i class="fas fa-plus mr-1"></i> Add New</button>
					</div>
					<div class="table-responsive" style="width: 100%;overflow-x: scroll;white-space: nowrap;background-color:#FFF;"><br>
						<table id="sli-table" style="width:100%;" class="display table table-sm table-bordered table-striped table-hover"></table>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- Import popup -->
	<div class="modal fade" id="sliImportModal" tabindex="-1" role="dialog" data-backdrop="static">
		<div class="modal-dialog modal-lg modal-dialog-centered">
			<form class="modal-content" id="sliImportForm" autocomplete="off">
				<div class="modal-header">
					<h4 class="modal-title">Import SLI <span id="sliImportTitle"></span></h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
				</div>
				<div class="modal-body">
					<div class="sli-imp-note">
						<i class="fas fa-info-circle"></i>
						<div>Only sheet <b id="sliImportSheet"></b> is read, and only rows with <b>Sts_Record = N</b>. SLI that already exist are skipped. Click <b>Preview</b> first to see what will happen.</div>
					</div>
					<div class="form-group mb-3">
						<label for="sliImportFile">Excel file</label>
						<div class="custom-file">
							<input type="file" class="custom-file-input" id="sliImportFile" accept=".xlsx,.xls">
							<label class="custom-file-label" for="sliImportFile" style="text-transform:none;font-weight:400;letter-spacing:0">Choose file...</label>
						</div>
					</div>
					<div id="sliImportResult" style="display:none"></div>
				</div>
				<div class="modal-footer justify-content-end">
					<button type="button" class="btn btn-light" data-dismiss="modal">Close</button>
					<button type="button" class="btn btn-outline-primary" id="sliImportPreview" disabled><i class="fas fa-eye mr-1"></i> Preview</button>
					<button type="button" class="btn btn-primary" id="sliImportRun" disabled><i class="fas fa-file-import mr-1"></i> Import</button>
				</div>
			</form>
		</div>
	</div>

	<!-- Add / Edit popup -->
	<div class="modal fade" id="sliModal" tabindex="-1" role="dialog" data-backdrop="static">
		<div class="modal-dialog modal-lg modal-dialog-centered">
			<form class="modal-content" id="sliForm" autocomplete="off">
				<div class="modal-header">
					<h4 class="modal-title"></i></span><span id="sliModalTitle"></span></h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
				</div>
				<div class="modal-body">
					<div class="row" id="sliRow">
						<div class="col-12">
							<div class="form-group">
								<label for="sli-f-sli">SLI <span class="text-danger">*</span></label>
								<div class="sli-field">
									<input type="text" class="form-control" id="sli-f-sli" maxlength="9" required pattern="[A-Za-z0-9]{9}" placeholder="02A01BB00">
									<button type="button" id="sliCheck" title="Check if this SLI already exists"><i class="fas fa-search"></i><span>Check</span></button>
								</div>
								<div class="sli-parts">
									<div class="sli-part" data-part="floor"><small>Floor</small><b></b></div>
									<div class="sli-part" data-part="cabinet"><small>Cabinet</small><b></b></div>
									<div class="sli-part" data-part="drawer"><small>Drawer</small><b></b></div>
									<div class="sli-part" data-part="folder"><small>Folder</small><b></b></div>
								</div>
								<small class="form-text text-muted">Saving writes every level: ST_Floor, ST_Cabinet and ST_Drawer rows are created if they do not exist yet, and the ST_Folder row is saved.</small>
							</div>
						</div>
						<div class="col-md-6" id="sliLocWrap" style="display:none">
							<div class="form-group">
								<label for="sli-f-loc">Location</label>
								<div id="sli-loc-slot"></div>
							</div>
						</div>
					</div>
				</div>
				<div class="modal-footer justify-content-end">
					<button type="button" class="btn btn-light" data-dismiss="modal">Cancel</button>
					<button type="submit" class="btn btn-primary" id="sliSave"><i class="fas fa-check mr-1"></i> Save</button>
				</div>
			</form>
		</div>
	</div>
</div>

<script>
// jQuery is loaded at the bottom of index.php, so wait for the DOM.
document.addEventListener('DOMContentLoaded', function () {
	var $ = window.jQuery;
	if (!$) return;

	var API = 'API/sli_crud.php';
	var meta = null, table = null, editRow = null;
	var selected = {}; // keyOf(row) -> SLI code, kept across pages and redraws
	var INT = ['int', 'bigint', 'smallint', 'tinyint'];
	var PARTS = { floor: [0, 2], cabinet: [2, 3], drawer: [5, 1], folder: [6, 3] };

	function esc(s) { return $('<div>').text(s).html(); }
	function post(action, extra) { return $.ajax({ url: API, type: 'POST', dataType: 'json', data: $.extend({ action: action }, extra) }); }
	function errMsg(xhr) { return (xhr.responseJSON && xhr.responseJSON.error) || 'Request failed (' + xhr.status + ').'; }
	function toast(icon, title) { Swal.fire({ toast: true, position: 'top-end', icon: icon, title: title, showConfirmButton: false, timer: 3000 }); }

	function cellRender(c) {
		return function (d, type) {
			if (d === null || d === undefined) return '';
			if (type !== 'display') return d;
			if (c.audit === 'sts') {
				if (d === 'A') return '<span class="badge badge-soft-success">Active</span>';
				if (d === 'X') return '<span class="badge badge-soft-danger">Deleted</span>';
				return '<span class="badge badge-soft-secondary">' + esc(d) + '</span>';
			}
			if (c.type === 'bit') return d ? '<span class="badge badge-soft-success">Yes</span>' : '<span class="badge badge-soft-secondary">No</span>';
			return esc(d);
		};
	}

	// (Re)build the filter dropdowns from meta.filters; a selection is kept when it is still an option
	function setupFilters() {
		var $box = $('#sliFilters');
		var prev = {};
		$box.find('.sli-filter').each(function () { prev[$(this).data('key')] = $(this).val(); $(this).select2('destroy'); });
		$box.empty();
		$.each(meta.filters || [], function (_, f) {
			var id = 'sli-flt-' + f.key;
			var $s = $('<select class="form-control form-control-sm sli-filter">').attr({ id: id, 'data-key': f.key }).append('<option value=""></option>'); // empty option = placeholder "All"
			$.each(f.options, function (_, o) { $s.append($('<option>').val(o.value).text(o.text)); });
			$box.append($('<div class="sli-flt">').append($('<label>').attr('for', id).text(f.label)).append($s));
			if (prev[f.key] && $s.find('option').filter(function () { return this.value === prev[f.key]; }).length) $s.val(prev[f.key]);
		});
		$('.sli-filter').select2({ theme: 'bootstrap4', width: '100%', allowClear: true, placeholder: 'All' });
	}
	$(document).on('change', '.sli-filter', function () { if (table) table.draw(); });
	$('#sliReset').on('click', function () { $('.sli-filter').val(null).trigger('change.select2'); table.draw(); });

	function build() {
		// import buttons: only the sources this cost center may import
		var allowedImp = $.map(meta.imports || [], String);
		$('.sli-import-btn').each(function () {
			var ok = allowedImp.indexOf(String(this.getAttribute('data-source'))) >= 0;
			this.style.display = ok ? 'inline-block' : 'none';
			console.log('SLI import', this.getAttribute('data-source'), ok ? 'shown' : 'hidden', 'allowed:', allowedImp);
		});
		setupFilters(); // before the first list request
		var cols = [{
			data: null, title: '<input type="checkbox" id="sliSelAll" title="Select all active rows on this page">', orderable: false, searchable: false, className: 'text-center align-middle',
			render: function (d, type, row) {
				if (type !== 'display' || row[meta.stsCol] === 'X') return '';
				return '<input type="checkbox" class="sli-sel"' + (selected[keyOf(row)] ? ' checked' : '') + '>';
			}
		}, {
			data: 'SLI_Combined', title: 'SLI', className: 'text-center align-middle text-nowrap',
			render: function (d, type) { return type === 'display' ? '<span class="sli-code">' + esc(d || '') + '</span>' : d; }
		}];
		$.each(meta.list, function (_, c) {
			cols.push({
				data: c.name, title: c.name.replace(/_/g, ' '), defaultContent: '', render: cellRender(c),
				className: 'text-center align-middle'
			});
		});
		cols.push({
			data: null, title: 'Action', orderable: false, searchable: false, className: 'text-center text-nowrap',
			render: function (d, type, row) {
				if (row[meta.stsCol] === 'X') { // inactive: restore only
					return '<button type="button" class="btn btn-default sli-restore" title="Restore"><i class="fas fa-undo"></i></button>';
				}
				return '<button type="button" class="btn btn-default sli-edit" title="Edit"><i class="fas fa-edit"></i></button> ' +
					'<button type="button" class="btn btn-default sli-del" title="Delete"><i class="fas fa-trash-alt"></i></button>';
			}
		});
		table = $('#sli-table').DataTable({
			processing: true, serverSide: true, order: [[1, 'asc']],
			lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, 'ALL']],
			ajax: {
				url: API, type: 'POST',
				data: function (d) {
					d.action = 'list';
					// the API counts columns without the checkbox column
					$.each(d.order || [], function (_, o) { o.column = Math.max(0, o.column - 1); });
					var f = {};
					$('.sli-filter').each(function () { if (this.value) f[$(this).data('key')] = this.value; });
					d.filters = JSON.stringify(f);
				},
				error: function (xhr) { toast('error', errMsg(xhr)); }
			},
			columns: cols,
			drawCallback: function () { updateSel(); }
		});
		$('#sliAdd').prop('disabled', false);
	}

	// live split of the typed SLI into its four parts
	function showParts() {
		var v = $('#sli-f-sli').val().toUpperCase();
		$.each(PARTS, function (p, r) {
			var s = v.substr(r[0], r[1]);
			$('.sli-part[data-part="' + p + '"]').toggleClass('is-empty', s.length < r[1]).find('b').text(s || '-'.repeat(r[1]));
		});
	}
	$('#sli-f-sli').on('input', function () { this.value = this.value.toUpperCase().replace(/[^A-Z0-9]/g, ''); showParts(); });

	function keyOf(row) {
		var k = {};
		$.each(meta.keycols, function (_, n) { k[n] = row[n] === undefined ? null : row[n]; });
		return JSON.stringify(k);
	}

	function openForm(row) {
		editRow = row || null;
		$('#sliModalTitle').text(row ? 'Edit SLI' : 'Add SLI');		
		$('#sli-f-sli').val(row ? row.SLI_Combined : '');
		$('#sliCheck').toggle(!row); // checking for an existing SLI only makes sense when adding

		if (meta.loc) {
			var curLoc = row && meta.locInFolder && row[meta.locInFolder] != null && $.trim(row[meta.locInFolder]) !== '' ? $.trim(row[meta.locInFolder]) : meta.defaultLoc;
			var $loc;
			if (meta.loc.options.length) { // dropdown from ST_Location
				$loc = $('<select class="form-control" id="sli-f-loc">');
				$loc.append('<option value=""></option>');
				$.each(meta.loc.options, function (_, o) { $loc.append($('<option>').val(o.value).text(o.text)); });
				if (curLoc && !$loc.find('option').filter(function () { return this.value === curLoc; }).length) $loc.append($('<option>').val(curLoc).text(curLoc));
			} else { // free text
				$loc = $('<input type="text" class="form-control" id="sli-f-loc">');
			}
			$loc.val(curLoc);
			$('#sli-loc-slot').empty().append($loc);
			$('#sliLocWrap').show();
		} else {
			$('#sliLocWrap').hide();
		}

		// extra fields go in the same row as Location; Folder Name first so it sits beside it
		$('#sliRow .sli-extra').remove();
		var $extra = $('#sliRow');
		var fields = $.grep(meta.form, function (c) { return c.name === meta.nameCol; })
			.concat($.grep(meta.form, function (c) { return c.name !== meta.nameCol; }));
		$.each(fields, function (_, c) {
			var $in;
			if (c.type === 'bit') {
				$in = $('<select class="form-control">');
				if (c.nullable) $in.append('<option value=""></option>');
				$in.append('<option value="1">Yes (1)</option><option value="0">No (0)</option>');
			} else {
				$in = $('<input class="form-control">').attr('type', c.type === 'date' ? 'date' : (INT.indexOf(c.type) >= 0 ? 'number' : 'text'));
				if (c.len > 0 && c.type.indexOf('char') >= 0) $in.attr('maxlength', c.len);
				if (c.type.indexOf('datetime') >= 0 || c.type === 'smalldatetime') $in.attr('placeholder', 'YYYY-MM-DD HH:MM:SS');
			}
			$in.attr({ name: c.name, id: 'sli-x-' + c.name });
			var req = !c.nullable && !c.hasdef;
			if (req) $in.prop('required', true);
			$in.val(row && row[c.name] !== null && row[c.name] !== undefined ? row[c.name] : '');
			if (row && c.pk && meta.haspk) $in.prop('readonly', true);
			var wide = c.name !== meta.nameCol && c.type.indexOf('char') >= 0 && (c.len < 0 || c.len > 60);
			$extra.append($('<div>').addClass('sli-extra ' + (wide ? 'col-12' : 'col-md-6')).append($('<div class="form-group">')
				.append($('<label>').attr('for', 'sli-x-' + c.name).text(c.name.replace(/_/g, ' ')).append(req ? ' <span class="text-danger">*</span>' : ''))
				.append($in)));
		});
		showParts();
		autoName(true);
		$('#sliModal').modal('show');
	}

	// Folder Name follows the SLI ("Folder Number " + folder code) until the user types their own.
	function autoName(reset) {
		if (!meta.nameCol) return;
		var $n = $('#sli-x-' + meta.nameCol);
		if (!$n.length) return;
		var folder = $('#sli-f-sli').val().substr(6, 3);
		var auto = meta.namePrefix + folder;
		if (reset) {
			var old = editRow ? String(editRow.SLI_Combined || '').substr(6, 3) : '';
			var cur = $.trim($n.val());
			$n.data('auto', cur === '' || cur === meta.namePrefix + old);
		}
		if ($n.data('auto') && folder.length) $n.val(auto);
		else if ($n.data('auto')) $n.val('');
		if (!$n.data('bound')) $n.data('bound', true).on('input', function () { $n.data('auto', false); });
	}
	$('#sli-f-sli').on('input', function () { autoName(false); });

	$(document).on('shown.bs.modal', '#sliModal', function () { $('#sli-f-sli').trigger('focus'); });

	// Check button: toast whether the typed SLI is already in ST_Folder
	$('#sliCheck').on('click', function () {
		var v = $('#sli-f-sli').val();
		if (!/^[A-Z0-9]{9}$/.test(v)) {
			Swal.fire({ icon: 'info', title: 'Enter the full SLI', text: 'SLI must be 9 characters: Floor 2 + Cabinet 3 + Drawer 1 + Folder 3.' });
			return;
		}
		var $b = $(this).prop('disabled', true), $i = $b.find('i').attr('class', 'fas fa-spinner fa-spin');
		post('check', { sli: v, loc: $('#sli-f-loc').val() || '' }).done(function (r) {
			if (r.exists) toast('warning', 'SLI ' + r.sli + (r.deleted ? ' already exists but is deleted. Restore it from the list.' : ' already exists.'));
			else toast('success', 'SLI ' + r.sli + ' is available.');
		}).fail(function (xhr) {
			Swal.fire({ icon: 'error', title: 'Check failed', text: errMsg(xhr) });
		}).always(function () { $b.prop('disabled', false); $i.attr('class', 'fas fa-search'); });
	});

	// ---- Import from Excel ----
	function impStat(cls, n, label) { return '<div class="sli-imp-stat ' + cls + '"><b>' + n + '</b><small>' + label + '</small></div>'; }
	function impList(title, items, cols) {
		if (!items.length) return '';
		var h = '<div class="small font-weight-bold mb-1">' + title + '</div><div class="sli-imp-list"><table><thead><tr><th>Excel row</th><th>SLI</th>' + (cols ? '<th>Reason</th>' : '') + '</tr></thead><tbody>';
		$.each(items, function (_, i) { h += '<tr><td>' + i.row + '</td><td><span class="sli-code">' + esc(i.sli) + '</span></td>' + (cols ? '<td>' + esc(i.msg) + '</td>' : '') + '</tr>'; });
		return h + '</tbody></table></div>';
	}
	function impRun(dry) {
		var f = $('#sliImportFile')[0].files[0];
		if (!f) return;
		var fd = new FormData();
		fd.append('action', 'import'); fd.append('source', impSource); fd.append('dry', dry ? '1' : '0'); fd.append('file', f);
		var $btns = $('#sliImportPreview, #sliImportRun').prop('disabled', true);
		var $act = $(dry ? '#sliImportPreview' : '#sliImportRun'), old = $act.html();
		$act.html('<i class="fas fa-spinner fa-spin mr-1"></i> ' + (dry ? 'Reading...' : 'Importing...'));
		$.ajax({ url: API, type: 'POST', data: fd, processData: false, contentType: false, dataType: 'json' }).done(function (r) {
			var h = '<div class="sli-imp-stats">' +
				impStat('', r.rows, 'Rows with N') +
				impStat('ok', r.created, dry ? 'Will be added' : 'Added') +
				impStat('warn', r.existsCount, 'Already exist') +
				impStat('bad', r.errorCount, 'Errors') +
				impStat('', r.ignored, 'Ignored (not N / other CC)') + '</div>';
			h += impList('Already exist (skipped)', r.exists, false) + impList('Errors', r.errors, true);
			if (!dry && r.levels.length) h += '<div class="small text-muted mb-2">Also created: ' + esc(r.levels.slice(0, 40).join(', ')) + (r.levels.length > 40 ? ' ...' : '') + '</div>';
			if (dry && r.mapped.length) h += '<div class="small text-muted">Extra columns filled from Excel: ' + esc(r.mapped.join(', ')) + '</div>';
			$('#sliImportResult').html(h).show();
			if (dry) $('#sliImportRun').prop('disabled', r.created === 0);
			else { table.draw(false); toast(r.errorCount ? 'warning' : 'success', r.created + ' SLI added' + (r.errorCount ? ', ' + r.errorCount + ' error(s).' : '.')); }
		}).fail(function (xhr) {
			Swal.fire({ icon: 'error', title: dry ? 'Preview failed' : 'Import failed', text: errMsg(xhr) });
			$('#sliImportRun').prop('disabled', true);
		}).always(function () { $act.html(old); $('#sliImportPreview').prop('disabled', false); if (!dry) $('#sliImportRun').prop('disabled', true); });
	}
	var impSource = '550';
	$('.sli-import-btn').on('click', function () {
		impSource = String($(this).data('source'));
		$('#sliImportTitle').text('(' + impSource + ')');
		$('#sliImportSheet').text('ST_SLI_Source_' + impSource);
		$('#sliImportFile').val('').next('label').text('Choose file...');
		$('#sliImportResult').hide().empty();
		$('#sliImportPreview, #sliImportRun').prop('disabled', true);
		$('#sliImportModal').modal('show');
	});
	$('#sliImportFile').on('change', function () {
		var f = this.files[0];
		$(this).next('label').text(f ? f.name : 'Choose file...');
		$('#sliImportResult').hide().empty();
		$('#sliImportRun').prop('disabled', true);
		$('#sliImportPreview').prop('disabled', !f);
	});
	$('#sliImportPreview').on('click', function () { impRun(true); });
	$('#sliImportRun').on('click', function () {
		Swal.fire({ icon: 'question', title: 'Import now?', text: 'New SLI from the Excel rows with Sts_Record = N will be added.', showCancelButton: true, confirmButtonText: 'Import' })
			.then(function (r) { if (r.isConfirmed) impRun(false); });
	});

	$('#sliForm').on('submit', function (e) {
		e.preventDefault();
		var data = {};
		$.each(meta.form, function (_, c) { data[c.name] = $('#sli-x-' + c.name).val(); });
		var extra = { sli: $('#sli-f-sli').val(), loc: $('#sli-f-loc').val() || '', data: JSON.stringify(data) };
		if (editRow) extra.key = keyOf(editRow);
		var $btn = $('#sliSave').prop('disabled', true);
		post(editRow ? 'update' : 'insert', extra).done(function (r) {
			$('#sliModal').modal('hide');
			table.draw(false);
			var msg = editRow ? 'SLI updated.' : 'SLI added.';
			if (r.created && r.created.length) msg += ' Created: ' + r.created.join(', ');
			toast('success', msg);
		}).fail(function (xhr) {
			if (xhr.status === 409) Swal.fire({ icon: 'warning', title: 'SLI already exists', text: errMsg(xhr) });
			else Swal.fire({ icon: 'error', title: 'Save failed', text: errMsg(xhr) });
		}).always(function () { $btn.prop('disabled', false); });
	});

	$('#sliAdd').on('click', function () { openForm(null); });

	$(document).on('click', '#sli-table .sli-edit', function () {
		openForm(table.row($(this).closest('tr')).data());
	});

	$(document).on('click', '#sli-table .sli-del', function () {
		var row = table.row($(this).closest('tr')).data();
		Swal.fire({
			icon: 'warning', title: 'Are you sure Delete SLI ' + row.SLI_Combined + '?',
			text: '',
			showCancelButton: true, confirmButtonColor: '#dc3545', confirmButtonText: 'Delete'
		}).then(function (r) {
			if (!r.isConfirmed) return;
			post('delete', { key: keyOf(row) }).done(function () {
				delete selected[keyOf(row)];
				table.draw(false);
				toast('success', 'SLI deleted.');
			}).fail(function (xhr) {
				Swal.fire({ icon: 'error', title: 'Delete failed', text: errMsg(xhr) });
			});
		});
	});

	// ---- Multiple delete ----
	function updateSel() {
		var n = Object.keys(selected).length;
		$('#sliSelCount').text(n);
		$('#sliDelSel').toggle(n > 0);
		var $cb = $('#sli-table .sli-sel');
		$('#sliSelAll').prop('checked', $cb.length > 0 && $cb.filter(':checked').length === $cb.length);
	}
	$(document).on('change', '#sli-table .sli-sel', function () {
		var row = table.row($(this).closest('tr')).data();
		if (this.checked) selected[keyOf(row)] = row.SLI_Combined; else delete selected[keyOf(row)];
		updateSel();
	});
	$(document).on('change', '#sliSelAll', function () {
		var on = this.checked;
		$('#sli-table .sli-sel').each(function () { $(this).prop('checked', on).trigger('change'); });
	});
	$('#sliDelSel').on('click', function () {
		var keys = Object.keys(selected), codes = $.map(keys, function (k) { return selected[k]; });
		Swal.fire({
			icon: 'warning', title: 'Delete ' + keys.length + ' SLI?',
			html: '<div style="max-height:10rem;overflow:auto;font-family:Consolas,monospace">' + $.map(codes, esc).join('<br>') + '</div>',
			showCancelButton: true, confirmButtonColor: '#dc3545', confirmButtonText: 'Delete ' + keys.length
		}).then(function (r) {
			if (!r.isConfirmed) return;
			post('delete_many', { keys: JSON.stringify($.map(keys, function (k) { return JSON.parse(k); })) }).done(function (res) {
				selected = {}; updateSel();
				table.draw(false);
				toast('success', res.count + ' SLI deleted.');
			}).fail(function (xhr) {
				Swal.fire({ icon: 'error', title: 'Delete failed', text: errMsg(xhr) });
			});
		});
	});

	$(document).on('click', '#sli-table .sli-restore', function () {
		var row = table.row($(this).closest('tr')).data();
		Swal.fire({
			icon: 'question', title: 'Restore SLI ' + row.SLI_Combined + '?',
			showCancelButton: true, confirmButtonText: 'Restore'
		}).then(function (r) {
			if (!r.isConfirmed) return;
			post('restore', { key: keyOf(row) }).done(function () {
				table.draw(false);
				toast('success', 'SLI restored.');
			}).fail(function (xhr) {
				Swal.fire({ icon: 'error', title: 'Restore failed', text: errMsg(xhr) });
			});
		});
	});

	post('meta').done(function (m) { meta = m; build(); })
		.fail(function (xhr) { toast('error', errMsg(xhr)); });
});
</script>
