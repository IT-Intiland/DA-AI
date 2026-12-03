<style>
	
	#ecpc-page .ecpc-grid td { vertical-align: middle; text-align: center; }
	#ecpc-page .ecpc-grid td.text-left { text-align: left !important; }
	#ecpc-page .ecpc-grid thead th { text-align: center !important; white-space: nowrap; font-size: .8rem; text-transform: uppercase; letter-spacing: .03em; color: #5b6673; }
	#ecpc-page .nav-tabs { border: 0; padding: .25rem 1rem 0; background: #fff; border-radius: .25rem .25rem 0 0; box-shadow: 0 1px 0 #eef0f3; }
	#ecpc-page .nav-tabs .nav-link { position: relative; color: #343a40; font-weight: 400; padding: .85rem 1.6rem; margin: 0; border: 0; border-radius: 0; background: transparent; transition: color .15s; }
	#ecpc-page .nav-tabs .nav-link:hover { color: #3c8dbc; }
	#ecpc-page .nav-tabs .nav-link::after { content: ''; position: absolute; left: 50%; bottom: 0; width: 0; height: 2px; background: #3c8dbc; border-radius: 2px; transform: translateX(-50%); transition: width .2s; }
	#ecpc-page .nav-tabs .nav-link.active { color: #3c8dbc; background: transparent; font-weight: 500; }
	#ecpc-page .nav-tabs .nav-link.active::after { width: 60%; }
	
	.badge-soft-success { background: #e3f6ec; color: #1a8f52; }
	.badge-soft-secondary { background: #eceff3; color: #5b6673; }
	.badge-soft-danger { background: #fde8ea; color: #c62d3d; }
	.badge-soft-success, .badge-soft-secondary, .badge-soft-danger { font-weight: 600; padding: .35em .65em; border-radius: 2rem; }
	.ecpc-toolbar { display: flex; flex-wrap: wrap; align-items: flex-end; gap: .75rem 1rem; padding-bottom: 1rem; margin-bottom: 1rem; border-bottom: 1px solid #eef0f3; }
	.ecpc-toolbar-title { align-self: center; font-size: .8rem; font-weight: 700; text-transform: uppercase; letter-spacing: .05em; color: #5b6673; }
	.ecpc-flt label { display: block; margin: 0 0 .15rem; font-size: .7rem; font-weight: 600; text-transform: uppercase; letter-spacing: .04em; color: #8a94a1; }
	.ecpc-flt .form-control { min-width: 9.5rem; border-radius: .4rem; }
	.ecpc-reset { align-self: flex-end; color: #6c7783; }
	.ecpc-toolbar .btn-success { font-weight: 600; border-radius: .45rem; padding: .4rem 1rem; box-shadow: 0 .15rem .4rem rgba(40,167,69,.25); }
	/* Check button lives inside the field, on the right, as a soft pill */
	.ecpc-modal .ecpc-field { position: relative; }
	.ecpc-modal .ecpc-field .form-control { padding-right: 6.4rem; }
	.ecpc-modal .ecpc-check { position: absolute; top: 50%; right: .35rem; transform: translateY(-50%); display: inline-flex; align-items: center; gap: .35rem; height: calc(100% - .7rem); border: 0; border-radius: 2rem; background: #e8f0fe; color: #1f6feb; font-size: .8rem; font-weight: 600; padding: 0 .9rem; transition: background .15s, color .15s; }
	.ecpc-modal .ecpc-check i { font-size: .75rem; }
	.ecpc-modal .ecpc-check:hover:not(:disabled) { background: #1f6feb; color: #fff; }
	.ecpc-modal .ecpc-check:focus { outline: 0; box-shadow: 0 0 0 .15rem rgba(31,111,235,.3); }
	.ecpc-modal .ecpc-check:disabled { opacity: .7; cursor: progress; }
	.ecpc-modal .modal-content { border: 0; border-radius: .7rem; box-shadow: 0 1rem 3rem rgba(0,0,0,.2); }
	.ecpc-modal .modal-header { border-bottom: 1px solid #eef0f3; padding: 1.1rem 1.5rem; }
	.ecpc-modal .modal-title { font-weight: 600; }
	.ecpc-modal .modal-body { padding: 1.5rem; }
	.ecpc-modal .modal-footer { border-top: 1px solid #eef0f3; padding: 1rem 1.5rem; }
	.ecpc-modal label { font-size: .8rem; font-weight: 600; color: #5b6673; text-transform: uppercase; letter-spacing: .03em; margin-bottom: .3rem; }
	.ecpc-modal .form-control { border-radius: .45rem; }
	.ecpc-modal .btn { border-radius: .45rem; padding-left: 1.2rem; padding-right: 1.2rem; }
</style>

<div id="ecpc-page">
	<div class="content-header">
		<div class="container-fluid">
			<div class="row mb-1 align-items-center">
				<div class="col-sm-8">
					<h1 class="m-0">ECPC</h1>
					<small class="text-muted">Entity Company and Profit Center master data</small>
				</div>
				<div class="col-sm-4">
					<ol class="breadcrumb float-sm-right">
						<li class="breadcrumb-item"><a href="index.php">Home</a></li>
						<li class="breadcrumb-item active">ECPC</li>
					</ol>
				</div>
			</div>
		</div>
	</div>

	<section class="content">
		<div class="container-fluid">
<?php $ecpcTabs = ['ec' => ['EC', 'Entity Company'], 'pc' => ['PC', 'Profit Center']]; ?>
			<div class="card">
				<div class="card-header p-0 pt-1 border-bottom-0">
					<ul class="nav nav-tabs" id="ecpc-tabs" role="tablist">
						<?php $first = true; foreach ($ecpcTabs as $k => $t): ?>
						<li class="nav-item">
							<a class="nav-link<?= $first ? ' active' : '' ?>" id="<?= $k ?>-tab" data-toggle="pill" href="#<?= $k ?>-pane" role="tab" aria-controls="<?= $k ?>-pane"><?= $t[1] ?></a>
						</li>
						<?php $first = false; endforeach; ?>
					</ul>
				</div>
				<div class="card-body">
					<div class="tab-content">
					<?php $first = true; foreach ($ecpcTabs as $k => $t): ?>
						<div class="tab-pane fade<?= $first ? ' show active' : '' ?>" id="<?= $k ?>-pane" role="tabpanel" aria-labelledby="<?= $k ?>-tab">
							<div class="ecpc-toolbar">
								<span class="ecpc-toolbar-title ecpc-has-flt"><i class="fas fa-filter mr-1"></i> Filter</span>
								<div class="ecpc-flt"><label for="<?= $k ?>-flt-loc">PC Location</label>
									<select class="form-control form-control-sm ecpc-filter" id="<?= $k ?>-flt-loc" data-match="loc"><option value="">All</option></select></div>
								<div class="ecpc-flt"><label for="<?= $k ?>-flt-src">Source</label>
									<select class="form-control form-control-sm ecpc-filter" id="<?= $k ?>-flt-src" data-match="src"><option value="">All</option></select></div>
								<button type="button" class="btn btn-link btn-sm ecpc-reset ecpc-has-flt" id="<?= $k ?>Reset"><i class="fas fa-undo mr-1"></i>Reset</button>
								<button type="button" class="btn btn-success ml-auto" id="<?= $k ?>Add" disabled><i class="fas fa-plus mr-1"></i> Add New</button>
							</div>
							<div class="table-responsive">
								<table id="<?= $k ?>-table" style="width:100%;" class="ecpc-grid display table table-sm table-bordered table-striped table-hover"></table>
							</div>
						</div>
					<?php $first = false; endforeach; ?>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- Add / Edit popups -->
	<?php foreach ($ecpcTabs as $k => $t): ?>
	<div class="modal fade ecpc-modal" id="<?= $k ?>Modal" tabindex="-1" role="dialog" data-backdrop="static">
		<div class="modal-dialog modal-lg modal-dialog-centered">
			<form class="modal-content" id="<?= $k ?>Form" autocomplete="off">
				<div class="modal-header">
					<h4 class="modal-title" id="<?= $k ?>ModalTitle"></h4>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
				</div>
				<div class="modal-body">
					<div class="row" id="<?= $k ?>Row"></div>
				</div>
				<div class="modal-footer justify-content-end">
					<button type="button" class="btn btn-light" data-dismiss="modal">Cancel</button>
					<button type="submit" class="btn btn-primary" id="<?= $k ?>Save"><i class="fas fa-check mr-1"></i> Save</button>
				</div>
			</form>
		</div>
	</div>
	<?php endforeach; ?>
</div>
<script>
// jQuery is loaded at the bottom of index.php, so wait for the DOM.
document.addEventListener('DOMContentLoaded', function () {
	var $ = window.jQuery;
	if (!$) return;

	var API = 'API/ecpc_crud.php';
	var INT = ['int', 'bigint', 'smallint', 'tinyint'];
	var FILTERS = { loc: /^(pc_?loc(ation)?|profit_?center_?loc(ation)?)$/i, src: /^(pc|ec)_?source$/i };
	var PAIR = /^(profit_?center_?name|pc_?source|entity_?code|ec_?source)$/i; // code/name and source share one row

	function esc(s) { return $('<div>').text(s).html(); }
	function errMsg(xhr) { return (xhr.responseJSON && xhr.responseJSON.error) || 'Request failed (' + xhr.status + ').'; }
	function toast(icon, title) { Swal.fire({ toast: true, position: 'top-end', icon: icon, title: title, showConfirmButton: false, timer: 3000 }); }

	// One CRUD instance per tab. p = element prefix (ec / pc), entity = API entity, label = text in messages.
	function Crud(p, entity, label) {
		var meta = null, table = null, editRow = null, fltCols = {};
		var T = '#' + p + '-table', M = '#' + p + 'Modal', pane = '#' + p + '-pane';

		function post(action, extra) { return $.ajax({ url: API, type: 'POST', dataType: 'json', data: $.extend({ action: action, entity: entity }, extra) }); }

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

		function setupFilters() {
			var any = false;
			$.each(FILTERS, function (k, re) {
				var c = $.grep(meta.form, function (f) { return f.options && re.test(f.name); })[0];
				var $s = $(pane + ' .ecpc-filter[data-match="' + k + '"]');
				if (!c) { $s.closest('.ecpc-flt').hide(); return; }
				any = true;
				fltCols[k] = c.name;
				$.each(c.options, function (_, o) { $s.append($('<option>').val(o).text(o)); });
			});
			if (!any) $(pane + ' .ecpc-has-flt').hide();
			$(pane + ' .ecpc-filter').on('change', function () { table.draw(); });
			$('#' + p + 'Reset').on('click', function () { $(pane + ' .ecpc-filter').val(''); table.draw(); });
		}

		function build() {
			setupFilters(); // before the first list request
			var cols = [];
			$.each(meta.list, function (_, c) {
				cols.push({ data: c.name, title: c.name.replace(/_/g, ' '), defaultContent: '', render: cellRender(c), className: /name/i.test(c.name) ? 'text-left align-middle' : 'text-center align-middle' });
			});
			cols.push({
				data: null, title: 'Action', orderable: false, searchable: false, className: 'text-center text-nowrap',
				render: function (d, type, row) {
					if (meta.stsCol && row[meta.stsCol] === 'X') { // inactive: restore only
						return '<button type="button" class="btn btn-default ecpc-restore" title="Restore"><i class="fas fa-undo"></i></button>';
					}
					return '<button type="button" class="btn btn-default ecpc-edit" title="Edit"><i class="fas fa-edit"></i></button>' +
						(meta.stsCol ? ' <button type="button" class="btn btn-default ecpc-del" title="Delete"><i class="fas fa-trash-alt"></i></button>' : '');
				}
			});
			table = $(T).DataTable({
				processing: true, serverSide: true, order: [[0, 'asc']],
				lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, 'ALL']],
				ajax: {
					url: API, type: 'POST',
					data: function (d) {
						d.action = 'list'; d.entity = entity;
						var f = {};
						$(pane + ' .ecpc-filter').each(function () { var n = fltCols[$(this).data('match')]; if (n && this.value) f[n] = this.value; });
						d.filters = JSON.stringify(f);
					},
					error: function (xhr) { toast('error', errMsg(xhr)); }
				},
				columns: cols
			});
			$('#' + p + 'Add').prop('disabled', false);
		}

		function keyOf(row) {
			var k = {};
			$.each(meta.keycols, function (_, n) { k[n] = row[n] === undefined ? null : row[n]; });
			return JSON.stringify(k);
		}
		function rowLabel(row) { return $.map(meta.keycols, function (n) { return $.trim(row[n]); }).join(' / '); }
		function curOf(row, c) { return row && row[c.name] !== null && row[c.name] !== undefined ? $.trim(row[c.name]) : ''; }

		function buildField(c, row, half) {
			var $in, cur = curOf(row, c);
			if (c.options) {
				$in = $('<select class="form-control">');
				if (c.nullable || (!row && !c.default)) $in.append('<option value=""></option>');
				$.each(c.options, function (_, o) { $in.append($('<option>').val(o).text(o)); });
				if (cur && c.options.indexOf(cur) < 0) $in.append($('<option>').val(cur).text(cur)); // keep a legacy value visible
			} else if (c.type === 'bit') {
				$in = $('<select class="form-control">');
				if (c.nullable) $in.append('<option value=""></option>');
				$in.append('<option value="1">Yes (1)</option><option value="0">No (0)</option>');
			} else {
				$in = $('<input class="form-control">').attr('type', c.type === 'date' ? 'date' : (INT.indexOf(c.type) >= 0 ? 'number' : 'text'));
				if (c.len > 0 && c.type.indexOf('char') >= 0) $in.attr('maxlength', c.len);
				if (c.type.indexOf('datetime') >= 0 || c.type === 'smalldatetime') $in.attr('placeholder', 'YYYY-MM-DD HH:MM:SS');
			}
			$in.attr({ name: c.name, id: p + '-x-' + c.name });
			if (c.pk && meta.keycols.length === 1 && meta.keymax > 0) $in.attr('maxlength', meta.keymax);
			var req = !c.nullable && !c.hasdef;
			if (req) $in.prop('required', true);
			$in.val(!row && c.default ? c.default : cur);
			if (row && c.pk && meta.haspk) $in.prop('readonly', true);
			var wide = !half && c.type.indexOf('char') >= 0 && (c.len < 0 || c.len > 60);
			var $ctl = $in;
			if (!row && c.pk && meta.keycols.length === 1) { // adding: Check button beside the key field
				$ctl = $('<div class="ecpc-field">').append($in)
					.append('<button type="button" class="ecpc-check" title="Check if this code already exists"><i class="fas fa-search"></i><span>Check</span></button>');
			}
			return $('<div>').addClass(wide ? 'col-12' : 'col-md-6').append($('<div class="form-group">')
				.append($('<label>').attr('for', p + '-x-' + c.name).text(c.name.replace(/_/g, ' ')).append(req ? ' <span class="text-danger">*</span>' : ''))
				.append($ctl));
		}

		function openForm(row) {
			editRow = row || null;
			$('#' + p + 'ModalTitle').text((row ? 'Edit ' : 'Add ') + label);
			var $row = $('#' + p + 'Row').empty();
			var pair = $.grep(meta.form, function (c) { return PAIR.test(c.name); });
			var paired = pair.length === 2, done = false;
			if (paired) pair.sort(function (a, b) { return /source/i.test(a.name) ? 1 : -1; }); // code/name, then source
			$.each(meta.form, function (_, c) {
				if (paired && PAIR.test(c.name)) {
					if (done) return;
					done = true;
					var $inner = $('<div class="row">');
					$.each(pair, function (_, q) { $inner.append(buildField(q, row, true)); });
					$row.append($('<div class="col-12">').append($inner));
					return;
				}
				$row.append(buildField(c, row, false));
			});
			$(M).modal('show');
		}

		// Check button: toast whether the typed code is already in the table
		$(document).on('click', M + ' .ecpc-check', function () {
			var v = $.trim($('#' + p + '-x-' + meta.keycols[0]).val());
			if (!v) { Swal.fire({ icon: 'info', title: 'Enter the code first' }); return; }
			var $b = $(this).prop('disabled', true), $i = $b.find('i').attr('class', 'fas fa-spinner fa-spin');
			post('check', { value: v }).done(function (r) {
				if (r.exists) toast('warning', r.value + (r.name ? ' - ' + r.name : '') + (r.deleted ? ' already exists but is deleted. Restore it from the list.' : ' already exists.'));
				else toast('success', r.value + ' is available.');
			}).fail(function (xhr) {
				Swal.fire({ icon: 'error', title: 'Check failed', text: errMsg(xhr) });
			}).always(function () { $b.prop('disabled', false); $i.attr('class', 'fas fa-search'); });
		});

		$('#' + p + 'Form').on('submit', function (e) {
			e.preventDefault();
			var data = {};
			$.each(meta.form, function (_, c) { data[c.name] = $('#' + p + '-x-' + c.name).val(); });
			var extra = { data: JSON.stringify(data) };
			if (editRow) extra.key = keyOf(editRow);
			var $btn = $('#' + p + 'Save').prop('disabled', true);
			post(editRow ? 'update' : 'insert', extra).done(function () {
				$(M).modal('hide');
				table.draw(false);
				toast('success', label + (editRow ? ' updated.' : ' added.'));
			}).fail(function (xhr) {
				if (xhr.status === 409) Swal.fire({ icon: 'warning', title: 'Already exists', text: errMsg(xhr) });
				else Swal.fire({ icon: 'error', title: 'Save failed', text: errMsg(xhr) });
			}).always(function () { $btn.prop('disabled', false); });
		});

		$('#' + p + 'Add').on('click', function () { openForm(null); });
		$(document).on('click', T + ' .ecpc-edit', function () { openForm(table.row($(this).closest('tr')).data()); });

		$(document).on('click', T + ' .ecpc-del', function () {
			var row = table.row($(this).closest('tr')).data();
			Swal.fire({
				icon: 'warning', title: 'Are you sure Delete ' + label + ' ' + rowLabel(row) + '?',
				showCancelButton: true, confirmButtonColor: '#dc3545', confirmButtonText: 'Delete'
			}).then(function (r) {
				if (!r.isConfirmed) return;
				post('delete', { key: keyOf(row) }).done(function () {
					table.draw(false); toast('success', label + ' deleted.');
				}).fail(function (xhr) { Swal.fire({ icon: 'error', title: 'Delete failed', text: errMsg(xhr) }); });
			});
		});

		$(document).on('click', T + ' .ecpc-restore', function () {
			var row = table.row($(this).closest('tr')).data();
			Swal.fire({
				icon: 'question', title: 'Restore ' + label + ' ' + rowLabel(row) + '?',
				showCancelButton: true, confirmButtonText: 'Restore'
			}).then(function (r) {
				if (!r.isConfirmed) return;
				post('restore', { key: keyOf(row) }).done(function () {
					table.draw(false); toast('success', label + ' restored.');
				}).fail(function (xhr) { Swal.fire({ icon: 'error', title: 'Restore failed', text: errMsg(xhr) }); });
			});
		});

		// Load the table the first time its tab is shown (DataTables sizes badly inside a hidden pane)
		var started = false;
		this.start = function () {
			if (started) return;
			started = true;
			post('meta').done(function (m) { meta = m; build(); })
				.fail(function (xhr) { toast('error', errMsg(xhr)); });
		};
		this.adjust = function () { if (table) table.columns.adjust(); };
	}

	var tabs = { ec: new Crud('ec', 'ec', 'Entity Company'), pc: new Crud('pc', 'pc', 'Profit Center') };
	tabs.ec.start();
	$('#ecpc-tabs a[data-toggle="pill"]').on('shown.bs.tab', function () {
		var t = tabs[this.id.replace('-tab', '')];
		t.start(); t.adjust();
	});
});
</script>