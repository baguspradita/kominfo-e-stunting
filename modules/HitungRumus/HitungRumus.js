// HitungRumus.js - Port dari SIGAS (modul 24) ke basefw SENAYAN
// Dibuka sebagai panel atau window. Data indikator diterima via MyApp.module.data
// (atau MyApp.curWindow.module.data) berisi minimal { kode_indikator }.
(function() {
    MyApp.renderMainTpl();

    var root = MyApp.$me();
    var dataModule = (MyApp.curWindow ? MyApp.curWindow.module : MyApp.module).data || {};
    var kode_indikator = dataModule.kode_indikator || '';

    var cbTahun = root.find('#cbTahun');
    var cbSumberData = root.find('.cbSumberData');
    var cbIndikator = root.find('.cbIndikator');
    var btTambahkan = root.find('.btTambahkan');
    var bodisimbol = root.find('.bodisimbol');
    var renderedEq = root.find('#renderedEq');
    var renderedEq2 = root.find('#renderedEq2');
    var tabelDataCapaian = root.find('#tabelDataCapaian');

    var equation = null;
    var simbolArr = {};
    var tempSimbol = 'a';
    var curTahun, curBulan, curDom, curDomKet;
    var indikatorList = [];

    /* ---------- tahun options ---------- */
    cbTahun.empty();
    for (var taun = 2013; taun <= (new Date().getFullYear() + 1); taun++) {
        cbTahun.append($('<option>', { value: taun, text: taun }));
    }
    cbTahun.val(new Date().getFullYear());
    var cbTahunSelect2Init = false;
    root.find('#hr2-tab').on('shown.bs.tab', function() {
        if (!cbTahunSelect2Init) {
            cbTahun.select2({ width: '100%' });
            cbTahunSelect2Init = true;
        }
    });

    /* ---------- data capaian perbulan ---------- */
    var loadDataPerbulan = function() {
        var params = {
            option: 'admin',
            action: 'list',
            kode_indikator: kode_indikator,
            tahun: cbTahun.val()
        };
        MyApp.ajax(params).done(function(resp) {
            if (!resp || !resp.data) return;
            $.each(resp.data, function(index, val) {
                var no = index + 1;
                var domData = 'data' + no;
                var domKeterangan = 'keterangan' + no;
                var dataVal = (val.dataku === null || val.dataku === undefined) ? 0 : val.dataku;
                var ketVal = (val.keterangan === null || val.keterangan === undefined) ? '' : val.keterangan;
                var attrs = "data-bulan='" + no + "' data-tahun='" + cbTahun.val() + "' data-dom='" + domData + "' data-domketerangan='" + domKeterangan + "'";
                var htmlData = dataVal +
                    "<a href='#' class='ms-2 editDataCapaian' title='Edit' " + attrs + ">" +
                    "<i class='bx bx-edit'></i></a>";
                var htmlKeterangan = ketVal +
                    "<a href='#' class='ms-2 editDataCapaian' title='Edit' " + attrs + ">" +
                    "<i class='bx bx-edit'></i></a>";
                root.find('.' + domData).html(htmlData);
                root.find('.' + domKeterangan).html(htmlKeterangan);
            });
        });
    };

    cbTahun.on('change', function() {
        loadDataPerbulan();
    });

    /* ---------- edit / simpan / set null data perbulan ---------- */
    tabelDataCapaian.on('click', '.editDataCapaian', function(e) {
        e.preventDefault();
        curTahun = $(this).data('tahun');
        curBulan = $(this).data('bulan');
        curDom = $(this).data('dom');
        curDomKet = $(this).data('domketerangan');
        var htmlEdit = "<input type='text' class='form-control form-control-sm inputDataCapaian" + curDom + "' value='" + $('.' + curDom).text() + "'>";
        var htmlKeterangan = "<input type='text' class='form-control form-control-sm inputDataCapaian" + curDomKet + "' value='" + $('.' + curDomKet).text() + "'>" +
            "<div class='mt-1'>" +
            "<a href='#' title='Simpan Data' class='me-2 saveDataCapaian' data-tahun='" + curTahun + "' data-bulan='" + curBulan + "' data-dom='" + curDom + "' data-domketerangan='" + curDomKet + "'>" +
            "<i class='bx bx-save'></i></a>" +
            "<a href='#' title='Set data null' class='setNullData' style='color:#d9534f' data-tahun='" + curTahun + "' data-bulan='" + curBulan + "' data-dom='" + curDom + "' data-domketerangan='" + curDomKet + "'>" +
            "<i class='bx bx-reset'></i></a>" +
            "</div>";
        root.find('.' + curDom).html(htmlEdit);
        root.find('.' + curDomKet).html(htmlKeterangan);
    });

    var simpanDataCapaian = function(setNull) {
        var data_fix = $('.inputDataCapaian' + curDom).val();
        var data_ket = $('.inputDataCapaian' + curDomKet).val();
        var params = {
            option: 'admin',
            action: 'simpanDataCapaian',
            kode_indikator: kode_indikator,
            tahun: curTahun,
            bulan: curBulan,
            data_fix: data_fix,
            data_ket: data_ket
        };
        if (setNull) {
            params.set_null = true;
        }
        MyApp.ajax(params).done(function(resp) {
            if (resp && resp.success === false) return;
            var htmlKeterangan = data_ket +
                "<a href='#' class='ms-2 editDataCapaian' data-bulan='" + curBulan + "' data-tahun='" + curTahun + "' data-dom='" + curDom + "' data-domketerangan='" + curDomKet + "'>" +
                "<i class='bx bx-edit'></i></a>";
            root.find('.' + curDom).html(setNull ? 0 : data_fix);
            root.find('.' + curDomKet).html(htmlKeterangan);
        });
    };

    tabelDataCapaian.on('click', '.saveDataCapaian', function(e) {
        e.preventDefault();
        curTahun = $(this).data('tahun');
        curBulan = $(this).data('bulan');
        curDom = $(this).data('dom');
        curDomKet = $(this).data('domketerangan');
        simpanDataCapaian(false);
    });

    tabelDataCapaian.on('click', '.setNullData', function(e) {
        e.preventDefault();
        curTahun = $(this).data('tahun');
        curBulan = $(this).data('bulan');
        curDom = $(this).data('dom');
        curDomKet = $(this).data('domketerangan');
        simpanDataCapaian(true);
    });

    /* ---------- helper ---------- */
    function nextChar(c) {
        return String.fromCharCode(c.charCodeAt(0) + 1);
    }

    var thnVal = function(val) {
        return (val.offset_tahun === null || val.offset_tahun === undefined) ? 0 : val.offset_tahun;
    };

    var rowSimbol = function(val) {
        return "" +
            "<tr>" +
            "<td class='text-center'><button type='button' class='btn btn-danger btn-sm btHapus' data-id='" + val.id + "' title='Hapus'>" +
            "<i class='bx bx-trash'></i></button></td>" +
            "<td class='text-center'>" + val.simbol_temp + "</td>" +
            "<td>" + val.sumberdata + "</td>" +
            "<td>" +
            "<input type='number' value='" + thnVal(val) + "' class='form-control form-control-sm d-inline-block numberTahun" + val.simbol_temp + "' readonly style='width:70px'> " +
            "<a href='#' title='Edit' data-classcancel='cancel" + val.simbol_temp + "' data-classsimpan='simpanTahun" + val.simbol_temp + "' data-class='numberTahun" + val.simbol_temp + "' class='editTahun'>" +
            "<i class='bx bx-edit'></i></a> " +
            "<a href='#' title='Simpan' style='color:#739e73' data-class='numberTahun" + val.simbol_temp + "' " +
            "data-classcancel='cancel" + val.simbol_temp + "' data-id='" + val.id + "' class='btSimpanTahun simpanTahun" + val.simbol_temp + "'>" +
            "<i class='bx bx-save'></i></a> " +
            "<a href='#' title='Batal' style='color:#d9534f' data-class='numberTahun" + val.simbol_temp + "' " +
            "data-classcancel='cancel" + val.simbol_temp + "' data-classsimpan='simpanTahun" + val.simbol_temp + "' class='btCancel cancel" + val.simbol_temp + "'>" +
            "<strong>X</strong></a>" +
            "</td>" +
            "</tr>";
    };

    /* ---------- tabel simbol ---------- */
    var loadTabelSimbol = function() {
        if (!kode_indikator) return;
        var params = { option: 'admin', action: 'listSimbol', kode_indikator: kode_indikator };
        MyApp.ajax(params).done(function(resp) {
            if (!resp || !resp.success || !resp.result) return;
            simbolArr = {};
            tempSimbol = 'a';
            bodisimbol.html('');
            $.each(resp.result, function(index, val) {
                simbolArr[val.simbol_temp] = val.kode_sumberdata;
                if (val.simbol_temp.charCodeAt(0) >= tempSimbol.charCodeAt(0)) {
                    tempSimbol = nextChar(val.simbol_temp);
                }
                bodisimbol.append(rowSimbol(val));
                root.find('.simpanTahun' + val.simbol_temp).hide();
                root.find('.cancel' + val.simbol_temp).hide();
            });
        });
    };

    root.find('.tabelsimbol').on('click', '.editTahun', function(e) {
        e.preventDefault();
        var classInput = root.find('.' + $(this).data('class'));
        classInput.prop('readonly', false).focus();
        root.find('.' + $(this).data('classsimpan')).show();
        root.find('.' + $(this).data('classcancel')).show();
    });

    root.find('.tabelsimbol').on('click', '.btSimpanTahun', function(e) {
        e.preventDefault();
        var classInput = root.find('.' + $(this).data('class'));
        classInput.prop('readonly', true);
        root.find('.' + $(this).data('classcancel')).hide();
        $(this).hide();
        var id = $(this).data('id');
        var params = { option: 'admin', action: 'updateTahunRelatif', id: id, tahun: classInput.val() };
        MyApp.ajax(params);
    });

    root.find('.tabelsimbol').on('click', '.btCancel', function(e) {
        e.preventDefault();
        var classInput = root.find('.' + $(this).data('class'));
        classInput.prop('readonly', true);
        root.find('.' + $(this).data('classsimpan')).hide();
        $(this).hide();
    });

    root.find('.bodisimbol').on('click', '.btHapus', function(e) {
        e.preventDefault();
        var id = $(this).data('id');
        if (confirm('Apakah anda yakin ingin menghapus simbol ini?')) {
            var params = { option: 'admin', action: 'delete', id: id };
            MyApp.ajax(params).done(function(resp) {
                if (resp && resp.success) {
                    loadTabelSimbol();
                }
            });
        }
    });

    /* ---------- sumber data ---------- */
    var sumberDataInit = false;
    var loadSumberData = function() {
        var params = { option: 'admin', action: 'sumberList' };
        MyApp.ajax(params).done(function(resp) {
            if (!resp || !resp.success || !resp.result) return;
            cbSumberData.html("<option value=''></option>");
            $.each(resp.result, function(index, val) {
                cbSumberData.append($('<option>', {
                    value: val.kode_sumberdata,
                    text: val.kode_sumberdata + ' - ' + val.sumberdata
                }));
            });
            if (!sumberDataInit) {
                cbSumberData.select2({ width: '100%', placeholder: '-pilih Sumber Data-' });
                sumberDataInit = true;
            }
            cbSumberData.val('').trigger('change');
        });
    };

    btTambahkan.click(function() {
        if (!kode_indikator) {
            alert('Silahkan pilih indikator terlebih dahulu');
            return;
        }
        if (!cbSumberData.val()) {
            alert('Silahkan pilih sumber data terlebih dahulu');
            return;
        }
        var params = {
            option: 'admin',
            action: 'addSbData',
            kode_indikator: kode_indikator,
            simbol: cbSumberData.val()
        };
        MyApp.ajax(params).done(function(resp) {
            if (!resp || !resp.success || !resp.result) return;
            $.each(resp.result, function(index, val) {
                simbolArr[val.simbol_temp] = val.kode_sumberdata;
                if (val.simbol_temp.charCodeAt(0) >= tempSimbol.charCodeAt(0)) {
                    tempSimbol = nextChar(val.simbol_temp);
                }
                bodisimbol.append(rowSimbol(val));
                root.find('.numberTahun' + val.simbol_temp).focus();
            });
        });
    });

    /* ---------- render equation ---------- */
    var buildEquation = function() {
        if (typeof eqEd === 'undefined') {
            renderedEq.html('<span class="text-danger">Komponen equation editor tidak dimuat</span>');
            return;
        }
        var jsonRumus = '{"type":"Equation","value":null,"operands":{"topLevelContainer":[{"type":"StackedFraction","value":null,"operands":{"numerator":[],"denominator":[]}}]}}';
        if (dataModule.json_rumus) {
            jsonRumus = dataModule.json_rumus;
        }
        equation = eqEd.Equation.constructFromJsonObj(JSON.parse(jsonRumus));
        renderedEq.empty();
        renderedEq.append(equation.domObj.value);
        equation.updateAll();
    };

    /* ---------- konversi equation JSON -> string rumus ---------- */
    var proses = function(type, operands) {
        var hasilReturn = '';
        switch (type) {
            case 'StackedFraction':
                var numeratorArr = operands.numerator;
                var numerator = '';
                $.each(numeratorArr, function(index, val) {
                    if (val.type == 'Symbol') {
                        numerator += simbolArr[val.value] ? simbolArr[val.value] : val.value;
                    } else {
                        numerator += proses(val.type, val.operands);
                    }
                });
                var denominatorArr = operands.denominator;
                var denominator = '';
                $.each(denominatorArr, function(index, val) {
                    if (val.type == 'Symbol') {
                        denominator += simbolArr[val.value] ? simbolArr[val.value] : val.value;
                    } else {
                        denominator += '(' + proses(val.type, val.operands);
                    }
                });
                hasilReturn += '(' + numerator + ')/(' + denominator + ')';
                break;

            case 'BigOperator':
                break;

            case 'SquareRoot':
                $.each(operands.radicand, function(index, val) {
                    if (val.type == 'Symbol') {
                        hasilReturn += simbolArr[val.value] ? simbolArr[val.value] : val.value;
                    } else {
                        hasilReturn += '(' + proses(val.type, val.operands);
                    }
                });
                hasilReturn = 'sqrt(' + hasilReturn + ')';
                break;
        }
        return hasilReturn;
    };

    MyApp.$me.jsonString = '';

    var renderRumusTeks = function() {
        var params = { option: 'admin', action: 'listSimbol', kode_indikator: kode_indikator };
        MyApp.ajax(params).done(function(resp) {
            if (!resp || !resp.success || !resp.result) return;
            var s = MyApp.$me.jsonString;
            if (s === '') {
                var jsonObj = $('.eqEdEquation').data('eqObject').buildJsonObj();
                s = JSON.stringify(jsonObj);
            }
            $.each(resp.result, function(index, val) {
                var toReplace = '{"type":"Symbol","value":"' + val.simbol_temp + '","operands":null}';
                var stringData = val.sumberdata.split(' ').join('-');
                var newJson = [];
                var i = stringData.length;
                var idx = 0;
                while (i--) {
                    newJson.push('{"type":"Symbol","value":"' + stringData.charAt(idx) + '","operands":null,"edited":null}');
                    idx++;
                }
                s = s.replace(toReplace, newJson.join());
            });
            var equation2 = eqEd.Equation.constructFromJsonObj(JSON.parse(s));
            renderedEq2.empty();
            renderedEq2.append(equation2.domObj.value);
            equation2.updateAll();
        });
    };

    /* ---------- simpan rumus (render + html2canvas + updateIndikator) ---------- */
    root.find('.btRender').click(function() {
        if (!kode_indikator) {
            alert('Silahkan pilih indikator terlebih dahulu');
            return;
        }
        var eqObj = $('.eqEdEquation').data('eqObject');
        if (!eqObj) {
            alert('Editor rumus belum siap');
            return;
        }
        var jsonObj = eqObj.buildJsonObj();
        var stringJson = JSON.stringify(jsonObj);
        MyApp.$me.jsonString = stringJson;
        var hasilRender = '';
        $.each(jsonObj.operands.topLevelContainer, function(index, val) {
            if (val.type == 'Symbol') {
                hasilRender += val.value;
            } else {
                hasilRender += '(' + proses(val.type, val.operands) + ')';
            }
        });

        renderRumusTeks();

        html2canvas(renderedEq[0], {
            onrendered: function(canvas) {
                var theCanvas = canvas.toDataURL();
                html2canvas(renderedEq2[0], {
                    onrendered: function(canvas) {
                        var theCanvas2 = canvas.toDataURL();
                        var params = {
                            Module: MyApp.curMod,
                            option: 'admin',
                            action: 'updateIndikator',
                            rumus: hasilRender,
                            stringJson: stringJson,
                            kode_indikator: kode_indikator,
                            operasi_math: 'operasi',
                            canvas: theCanvas,
                            canvas2: theCanvas2
                        };
                        $.ajax({ url: 'service.php', type: 'POST', data: params }).done(function(resp) {
                            MyApp.$me.jsonString = '';
                            if (typeof resp === 'string') {
                                try {
                                    resp = JSON.parse(resp);
                                } catch (e) {}
                            }
                            if (resp && resp.success === false) {
                                alert(resp.msg || 'Gagal menyimpan rumus');
                            } else {
                                alert(resp && resp.msg ? resp.msg : 'Berhasil menyimpan');
                            }
                        });
                    }
                });
            }
        });
    });

    /* ---------- indikator picker (fallback jika dibuka dari menu tanpa data) ---------- */
    cbIndikator.select2({ width: '100%', placeholder: '-pilih Indikator-' });

    var initModule = function() {
        root.find('.indikator-h2').text('Indikator : ' + (dataModule.indikator || ''));
        loadDataPerbulan();
        loadTabelSimbol();
        buildEquation();
        loadSumberData();
    };

    var loadIndikatorList = function() {
        var params = { option: 'admin', action: 'listIndikator' };
        MyApp.ajax(params).done(function(resp) {
            if (!resp || !resp.success || !resp.result) return;
            indikatorList = resp.result;
            cbIndikator.html("<option value=''></option>");
            $.each(resp.result, function(index, val) {
                cbIndikator.append($('<option>', {
                    value: val.kode_indikator,
                    text: val.kode_indikator + ' - ' + val.indikator
                }));
            });
            if (kode_indikator) {
                cbIndikator.val(kode_indikator).trigger('change');
            }
        });
    };

    cbIndikator.on('change', function() {
        var picked = cbIndikator.val() || '';
        if (picked === '') return;
        kode_indikator = picked;
        dataModule.kode_indikator = picked;
        var found = null;
        $.each(indikatorList, function(index, val) {
            if (val.kode_indikator === picked) {
                found = val;
                return false;
            }
        });
        dataModule.indikator = found ? found.indikator : '';
        dataModule.json_rumus = found ? found.json_rumus : '';
        initModule();
    });

    if (kode_indikator) {
        dataModule.indikator = dataModule.indikator || '';
        dataModule.json_rumus = dataModule.json_rumus || '';
    }
    loadIndikatorList();

    /* bootstrap equation editor (plugins/equation) */
    if (typeof loadFonts === 'function' && typeof setup === 'function') {
        if (!imagesLoaded) {
            loadFonts(setup);
            loadImages([], setup);
        }
    }

    root.find('.modal-backdrop').addClass('hide');
    setTimeout(function() {
        root.find('.overlay').hide();
    }, 500);
}());

//# sourceURL=HitungRumus.js
