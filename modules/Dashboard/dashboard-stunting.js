
window.initStuntingDashboard = function() {
    if (window.__stuntingDash) { window.destroyStuntingDashboard(); }
    window.__stuntingDash = { map: null };
    var _knownChartIds = Object.keys((window.Chart && Chart.instances) || {});
    const data = window.STUNTING_DATA;
    const geojsonKap = window.GEOJSON_KAP;
    const geojsonKal = window.GEOJSON_KAL;

    if (!data || !geojsonKap || !geojsonKal) {
        console.error("Data tidak ditemukan!");
        return;
    }

    Chart.defaults.color = '#475569';
    Chart.defaults.font.family = "system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif";

    function toYearNum(p) {
        if (!p) return null;
        if (typeof p === 'object') return +(p.tahun || p.year || 0);
        const s = String(p);
        const m = s.match(/^(\d{4})/);
        return m ? +m[1] : +s;
    }

    function getProp(obj, prefix, period) {
        if (!obj) return undefined;
        const key = typeof period === 'object' ? period.key : String(period);
        const yr = toYearNum(period);
        if (obj[prefix + '_' + key] !== undefined) return obj[prefix + '_' + key];
        if (yr && obj[prefix + '_' + yr] !== undefined) return obj[prefix + '_' + yr];
        return undefined;
    }

    // Standar urutan 17 Kapanewon Sleman sesuai kode BPS / Kemendagri (berawal dari Moyudan s/d Cangkringan)
    const KAP_BPS_ORDER = [
        'MOYUDAN', 'MINGGIR', 'SEYEGAN', 'GODEAN', 'GAMPING',
        'MLATI', 'DEPOK', 'BERBAH', 'PRAMBANAN', 'KALASAN',
        'NGEMPLAK', 'NGAGLIK', 'SLEMAN', 'TEMPEL', 'TURI',
        'PAKEM', 'CANGKRINGAN'
    ];

    function sortKapBps(arr) {
        return (arr || []).slice().sort(function (a, b) {
            var cleanA = String(a || '').replace(/^Kapanewon\s+/i, '').trim().toUpperCase();
            var cleanB = String(b || '').replace(/^Kapanewon\s+/i, '').trim().toUpperCase();
            var ia = KAP_BPS_ORDER.indexOf(cleanA);
            var ib = KAP_BPS_ORDER.indexOf(cleanB);
            if (ia !== -1 && ib !== -1) return ia - ib;
            if (ia !== -1) return -1;
            if (ib !== -1) return 1;
            return String(a).localeCompare(String(b));
        });
    }

    // Standar urutan 86 Kalurahan Sleman sesuai kode BPS resmi (3404010001 s/d 3404170005)
    const KAL_BPS_REF = {
        'SUMBERRAHAYU': '3404010001', 'SUMBERSARI': '3404010002', 'SUMBERAGUNG': '3404010003', 'SUMBERARUM': '3404010004',
        'SENDANGMULYO': '3404020001', 'SENDANGARUM': '3404020002', 'SENDANGREJO': '3404020003', 'SENDANGSARI': '3404020004', 'SENDANGAGUNG': '3404020005',
        'MARGOLUWIH': '3404030001', 'MARGODADI': '3404030002', 'MARGOMULYO': '3404030003', 'MARGOAGUNG': '3404030004', 'MARGOKATON': '3404030005',
        'SIDOREJO': '3404040001', 'SIDOLUHUR': '3404040002', 'SIDOMULYO': '3404040003', 'SIDOAGUNG': '3404040004', 'SIDOKARTO': '3404040005', 'SIDOARUM': '3404040006', 'SIDOMOYO': '3404040007',
        'BALECATUR': '3404050001', 'AMBARKETAWANG': '3404050002', 'BANYURADEN': '3404050003', 'NOGOTIRTO': '3404050004', 'TRIHANGGO': '3404050005',
        'TIRTOADI': '3404060001', 'SUMBERADI': '3404060002', 'TLOGOADI': '3404060003', 'SENDANGADI': '3404060004', 'SINDUADI': '3404060005',
        'CATURTUNGGAL': '3404070001', 'MAGUWOHARJO': '3404070002', 'CONDONGCATUR': '3404070003',
        'SENDANGTIRTO': '3404080001', 'TEGALTIRTO': '3404080002', 'JOGOTIRTO': '3404080003', 'KALITIRTO': '3404080004',
        'SUMBERHARJO': '3404090001', 'WUKIRHARJO': '3404090002', 'GAYAMHARJO': '3404090003', 'SAMBIREJO': '3404090004', 'MADUREJO': '3404090005', 'BOKOHARJO': '3404090006',
        'PURWOMARTANI': '3404100001', 'TIRTOMARTANI': '3404100002', 'TAMANMARTANI': '3404100003', 'SELOMARTANI': '3404100004',
        'WEDOMARTANI': '3404110001', 'UMBULMARTANI': '3404110002', 'WIDODOMARTANI': '3404110003', 'BIMOMARTANI': '3404110004', 'SINDUMARTANI': '3404110005',
        'SARIHARJO': '3404120001', 'SINDUHARJO': '3404120002', 'MINOMARTANI': '3404120003', 'SUKOHARJO': '3404120004', 'SARDONOHARJO': '3404120005', 'DONOHARJO': '3404120006',
        'CATURHARJO': '3404130001', 'TRIHARJO': '3404130002', 'TRIDADI': '3404130003', 'PANDOWOHARJO': '3404130004', 'TRIMULYO': '3404130005',
        'BANYUREJO': '3404140001', 'TAMBAKREJO': '3404140002', 'SUMBERREJO': '3404140003', 'PONDOKREJO': '3404140004', 'MOROREJO': '3404140005', 'MARGOREJO': '3404140006', 'LUMBUNGREJO': '3404140007', 'MERDIKOREJO': '3404140008',
        'BANGUNKERTO': '3404150001', 'DONOKERTO': '3404150002', 'GIRIKERTO': '3404150003', 'WONOKERTO': '3404150004',
        'PURWOBINANGUN': '3404160001', 'CANDIBINANGUN': '3404160002', 'HARJOBINANGUN': '3404160003', 'PAKEMBINANGUN': '3404160004', 'HARGOBINANGUN': '3404160005',
        'WUKIRSARI': '3404170001', 'ARGOMULYO': '3404170002', 'GLAGAHARJO': '3404170003', 'KEPUHHARJO': '3404170004', 'UMBULHARJO': '3404170005'
    };

    function getKalBpsCode(kalName) {
        if (!kalName) return '';
        var rawKey = String(kalName).trim().toUpperCase();
        var cleanKey = rawKey.replace(/^KALURAHAN\s+/i, '').replace(/[^A-Z0-9]/g, '');

        if (data.kalurahan) {
            if (data.kalurahan[kalName] && data.kalurahan[kalName].kode_bps) {
                return String(data.kalurahan[kalName].kode_bps);
            }
            if (data.kalurahan[rawKey] && data.kalurahan[rawKey].kode_bps) {
                return String(data.kalurahan[rawKey].kode_bps);
            }
            if (data.kalurahan[cleanKey] && data.kalurahan[cleanKey].kode_bps) {
                return String(data.kalurahan[cleanKey].kode_bps);
            }
        }

        if (KAL_BPS_REF[cleanKey]) {
            return KAL_BPS_REF[cleanKey];
        }
        if (KAL_BPS_REF[rawKey]) {
            return KAL_BPS_REF[rawKey];
        }

        if (geojsonKal && Array.isArray(geojsonKal.features)) {
            var feat = geojsonKal.features.find(function (f) {
                var p = (f && f.properties) || {};
                var pNama = String(p.nama || '').replace(/[^A-Z0-9]/gi, '').toUpperCase();
                return pNama === cleanKey || pNama === rawKey;
            });
            if (feat && feat.properties && feat.properties.kode_bps) {
                return String(feat.properties.kode_bps);
            }
        }

        return '';
    }

    const rawKapKeys = Object.keys(data.kapanewon || {});
    const kapList = rawKapKeys.length > 0
        ? sortKapBps(rawKapKeys)
        : KAP_BPS_ORDER.map(k => k.charAt(0) + k.slice(1).toLowerCase());


    // --- S6 (revisi): sumber dropdown "Tahun Data" = menu Pengaturan Tahun ---
    // Daftar tahun AKTIF (ref_tahun) kini dikontrol lewat modul SettingTahun.
    // Fallback ke daftar dari data bila backend belum mengirim tahun_aktif
    // (mis. halaman lama / DB fresh tanpa ref_tahun), agar tidak blank.
    function collectYearsFrom(obj) {
        const set = {};
        Object.keys(obj || {}).forEach(function (k) {
            const m = k.match(/^(?:prevalensi|stunting|new_stunting|krs|penimbangan)_(\d{4})$/);
            if (m) { set[+m[1]] = true; }
        });
        return Object.keys(set).map(Number).sort(function (a, b) { return b - a; });
    }
    function collectYearsAcross(obj) {
        const set = {};
        Object.keys(obj || {}).forEach(function (region) {
            collectYearsFrom(obj[region]).forEach(function (y) { set[y] = true; });
        });
        return Object.keys(set).map(Number).sort(function (a, b) { return b - a; });
    }
    function normalizeYears(arr) {
        if (!Array.isArray(arr)) return [];
        return arr.map(function (y) {
            if (typeof y === 'object' && y !== null) {
                return +(y.tahun || y.year || 0);
            }
            return +y;
        }).filter(function (y) { return y > 0; })
            .filter(function (y, idx, self) { return self.indexOf(y) === idx; })
            .sort(function (a, b) { return b - a; });
    }
    function filterYearsWithData(activeList, dataList) {
        if (!Array.isArray(dataList) || dataList.length === 0) return [];
        if (!Array.isArray(activeList) || activeList.length === 0) return dataList.slice().sort(function(a, b) { return b - a; });
        var valid = activeList.filter(function (y) { return dataList.indexOf(y) >= 0; });
        return (valid.length > 0 ? valid : dataList).slice().sort(function(a, b) { return b - a; });
    }
    const tahunAktif = normalizeYears(data.tahun_aktif_simple || data.tahun_aktif);
    // Periode aktif dari backend (ref_tahun aktif=1, urut tahun DESC, semester DESC)
    const periodeAktifList = [];
    const periodeByKey = {};
    if (Array.isArray(data.tahun_aktif)) {
        data.tahun_aktif.forEach(function (item) {
            if (item && typeof item === 'object') {
                const y = +(item.tahun || item.year || 0);
                const s = +(item.semester || 1);
                const k = item.key || (y + '-' + s);
                const lbl = item.label || ('Tahun ' + y + ' Semester ' + s);
                if (y > 0 && !periodeByKey[k]) {
                    const obj = { tahun: y, semester: s, key: k, label: lbl };
                    periodeAktifList.push(obj);
                    periodeByKey[k] = obj;
                    if (!periodeByKey[String(y)]) {
                        periodeByKey[String(y)] = obj;
                    }
                }
            } else if (+item > 0) {
                const y = +item;
                const k = String(y);
                if (!periodeByKey[k]) {
                    const obj = { tahun: y, semester: 1, key: k, label: 'Tahun ' + y };
                    periodeAktifList.push(obj);
                    periodeByKey[k] = obj;
                }
            }
        });
    }

    // Peta metadata semester
    const semesterMap = {};
    periodeAktifList.forEach(function (p) {
        semesterMap[p.tahun] = p.semester;
    });

    function getPeriodInfo(k) {
        if (!k) return null;
        const s = String(k);
        if (periodeByKey[s]) return periodeByKey[s];
        if (s.indexOf('-') !== -1) {
            const pts = s.split('-');
            return { key: s, tahun: +pts[0], semester: +pts[1], label: 'Tahun ' + pts[0] + ' Semester ' + pts[1] };
        }
        const yr = +s;
        const sem = semesterMap[yr] || 1;
        return { key: s, tahun: yr, semester: sem, label: 'Tahun ' + yr + ' Semester ' + sem };
    }

    function getSemesterLabel(y) {
        const info = getPeriodInfo(y);
        return info ? ('Semester ' + info.semester) : 'Semester 1';
    }

    function getPeriodLabel(p) {
        if (!p) return '';
        if (typeof p === 'object') return p.label || p.key || String(p.tahun);
        const s = String(p);
        const found = periodeAktifList.find(function (item) { return item.key === s; });
        if (found) return found.label || found.key;
        const foundByYear = periodeAktifList.find(function (item) { return String(item.tahun) === s; });
        if (foundByYear) return foundByYear.label || foundByYear.key;
        if (/^\d{4}$/.test(s)) {
            const sem = semesterMap[+s] || 1;
            return 'Tahun ' + s + ' Semester ' + sem;
        }
        return s;
    }

    function getLatestMetricYear(dataItems, prefix) {
        for (let i = 0; i < periodeAktifList.length; i++) {
            const p = periodeAktifList[i];
            const hasData = dataItems.some(function (d) {
                const val = getProp(d, prefix, p);
                return val !== undefined && val !== null && (prefix === 'stunting' || prefix === 'prevalensi' ? +val > 0 : true);
            });
            if (hasData) return p.key || String(p.tahun || p);
        }
        let maxYear = 0;
        dataItems.forEach(function (d) {
            Object.keys(d || {}).forEach(function (k) {
                const m = k.match(new RegExp('^' + prefix + '_(\\d{4})'));
                if (m && +m[1] > maxYear && d[k] !== null && d[k] !== undefined && (prefix === 'stunting' || prefix === 'prevalensi' ? +d[k] > 0 : true)) {
                    maxYear = +m[1];
                }
            });
        });
        return maxYear > 0 ? String(maxYear) : null;
    }

    function periodHasData(p, datasetType) {
        if (!p) return false;
        if (datasetType === 'kap') {
            return kapList.some(function (k) {
                const o = data.kapanewon && data.kapanewon[k];
                if (!o) return false;
                const st = getProp(o, 'stunting', p);
                const pv = getProp(o, 'prevalensi', p);
                return (st !== undefined && st !== null && +st > 0) || (pv !== undefined && pv !== null && +pv > 0);
            });
        }
        if (datasetType === 'kal') {
            return Object.keys(data.kalurahan || {}).some(function (k) {
                const o = data.kalurahan[k];
                if (!o) return false;
                const pv = getProp(o, 'prevalensi', p);
                return pv !== undefined && pv !== null && +pv > 0;
            });
        }
        if (datasetType === 'det') {
            const yrKey = typeof p === 'object' ? p.key : String(p);
            const yrNum = toYearNum(p);
            const detObj = (data.determinan && (data.determinan[yrKey] || data.determinan[yrNum] || data.determinan[String(yrNum)])) || {};
            return Object.keys(detObj).some(function (k) {
                const d = detObj[k];
                return d && (+d.stunting > 0 || +d.rokok_ada > 0 || +d.jkn_tidak > 0 || +d.jamban_tidak > 0 || +d.air_tidak > 0 || +d.kek_ya > 0);
            });
        }
        if (datasetType === 'tpk') {
            const yrKey = typeof p === 'object' ? p.key : String(p);
            const yrNum = toYearNum(p);
            const tpkObj = data['tpk_' + yrKey] || data['tpk_' + yrNum] || {};
            return Object.keys(tpkObj).some(function (k) {
                const row = tpkObj[k] || {};
                return (+row.bumil_sasaran > 0 || +row.catin_sasaran > 0 || +row.balita_sasaran > 0 || +row.baduta_sasaran > 0);
            });
        }
        if (datasetType === 'sasaran') {
            const yrNum = toYearNum(p);
            const sasList = (data.sasaran && (data.sasaran[yrNum] || data.sasaran[String(yrNum)])) || [];
            const list = Array.isArray(sasList) ? sasList : Object.values(sasList);
            return list.length > 0 && list.some(function (row) {
                return row && (+row.bumil_kek > 0 || +row.bumil_anemia > 0 || +row.bblr > 0);
            });
        }
        if (datasetType === 'kb') {
            const kd = data.kb && data.kb.data;
            const yrNum = toYearNum(p);
            const rows = (kd && (kd[yrNum] || kd[String(yrNum)])) || [];
            const list = Array.isArray(rows) ? rows : Object.values(rows);
            return list.length > 0 && list.some(function (r) { return r && +r.total > 0; });
        }
        if (datasetType === 'kb_keguguran') {
            const kgd = data.kb_keguguran && data.kb_keguguran.data;
            const yrNum = toYearNum(p);
            const rows = (kgd && (kgd[yrNum] || kgd[String(yrNum)])) || [];
            const list = Array.isArray(rows) ? rows : Object.values(rows);
            return list.length > 0 && list.some(function (r) { return r && +r.total > 0; });
        }
        return false;
    }

    function filterPeriods(datasetType) {
        if (periodeAktifList.length === 0) return [];
        return periodeAktifList.filter(function (p) {
            return periodHasData(p, datasetType);
        });
    }

    function dedupePeriodsByYear(periods) {
        const seenYears = {};
        const result = [];
        (periods || []).forEach(function (p) {
            const yr = toYearNum(p);
            if (yr && !seenYears[yr]) {
                seenYears[yr] = true;
                result.push(p);
            }
        });
        return result;
    }

    // Dropdown memakai periode aktif yang ada datanya (deduplikasi semester semu untuk data tahunan)
    const kapYears = dedupePeriodsByYear(filterPeriods('kap'));
    const kalYears = dedupePeriodsByYear(filterPeriods('kal'));
    const detYears = dedupePeriodsByYear(filterPeriods('det'));
    const tpkYears = (function () {
        const raw = filterPeriods('tpk');
        return dedupePeriodsByYear(raw);
    })();

    const LY = (kapYears[0] && kapYears[0].key) || (periodeAktifList[0] && periodeAktifList[0].key) || '2025-2';

    let penKey = null;
    const PEN_PREFIX_LEN = 'penimbangan_'.length; // 12 — slice(13) adalah bug lama
    Object.keys(data).forEach(function (k) {
        const m = k.match(/^penimbangan_(\d{4})$/);
        if (m && (!penKey || +m[1] > +penKey.slice(PEN_PREFIX_LEN))) { penKey = k; }
    });
    const Lkal = (function () {
        const foundComplete = kalYears.find(function (p) {
            const k = typeof p === 'object' ? p.key : String(p);
            const th = typeof p === 'object' ? String(p.tahun) : k.split('-')[0];
            return Object.keys(data.kalurahan || {}).some(function (name) {
                const o = data.kalurahan[name];
                const pv = o && (o['prevalensi_' + k] !== undefined ? o['prevalensi_' + k] : o['prevalensi_' + th]);
                return pv !== undefined && pv !== null;
            });
        });
        if (foundComplete) return foundComplete.key;
        return (kalYears[0] && kalYears[0].key) || LY;
    })();
    const Ldet = (function () {
        const found25 = detYears.find(function (p) { return toYearNum(p) === 2025; });
        if (found25) return found25.key;
        return (detYears[0] && detYears[0].key) || LY;
    })();
    const Ltpk = (tpkYears[0] && tpkYears[0].key) || null;
    const Lpen = penKey ? +penKey.slice(PEN_PREFIX_LEN) : (kapYears[0] ? kapYears[0].tahun : 2025);
    const penBlock = (penKey && data[penKey]) ? data[penKey] : { kapanewon: {}, kalurahan: {} };
    const kabPrevList = (data.kabupaten && Array.isArray(data.kabupaten.prevalensi_3_tahun)) ? data.kabupaten.prevalensi_3_tahun : [];
    const kabPrevByYear = {};
    kabPrevList.forEach(function (p) { kabPrevByYear[+p.tahun] = p; });

    const kabLatestYear = (function () {
        if (kabPrevList.length > 0) {
            return +kabPrevList[kabPrevList.length - 1].tahun; // 2025
        }
        let maxYear = 0;
        Object.keys(data.kabupaten || {}).forEach(function (k) {
            const m = k.match(/^total_stunting_(\d{4})$/);
            if (m && +m[1] > maxYear) maxYear = +m[1];
        });
        return maxYear > 0 ? maxYear : (toYearNum(LY) || 2025);
    })();

    const kapYearsData = collectYearsAcross(data.kapanewon);
    // 3 tahun untuk panel hover + chart prevalensi 3 tahun:
    // pakai tahun aktif terbaru (3 teratas), urut naik untuk label chart.
    const panelYears3 = (function () {
        const raw = (kapYears.length ? kapYears : (tahunAktif.length ? tahunAktif : kapYearsData));
        const years = [];
        raw.forEach(function (item) {
            const y = (item && typeof item === 'object') ? +(item.tahun || item.year || 0) : +item;
            if (y > 0 && years.indexOf(y) === -1) {
                years.push(y);
            }
        });
        if (years.length < 3 && kabPrevList.length) {
            kabPrevList.forEach(function (p) {
                const y = +p.tahun;
                if (y > 0 && years.indexOf(y) === -1) {
                    years.push(y);
                }
            });
        }
        const src = years.slice(0, 3);
        if (src.length === 0) {
            const cur = new Date().getFullYear();
            return [cur - 2, cur - 1, cur];
        }
        return src.slice().sort(function (a, b) {
            return (a.tahun || a) - (b.tahun || b);
        });
    })();

    // Mode COMPARE: 3 periode aktif terbaru (tahun kalender unik)
    const kapCompYears = Array.from(new Set(kapYears.map(toYearNum))).filter(y => y && y > 0).slice(0, 3).reverse();
    const kalCompYears = Array.from(new Set(kalYears.map(toYearNum))).filter(y => y && y > 0).slice(0, 3).reverse();
    const SERIES_COLORS = ['rgba(5, 150, 105, 0.6)', 'rgba(100, 116, 139, 0.5)', '#6366f1'];
    const SERIES_COLORS2 = ['rgba(5, 150, 105, 0.5)', 'rgba(2, 132, 199, 0.4)', '#0284c7'];
    let mapObj = null;
    let selectSasaranYear = null;
    function setText(id, t) { const el = document.getElementById(id); if (el && t !== undefined && t !== null) { el.textContent = t; } }
    function kabPrevOf(y) { const yr = toYearNum(y); const p = (yr && kabPrevByYear[yr]) || kabPrevByYear[y]; return p ? (Number(p.prevalensi) + '%') : '-'; }
    function fmtInt(x) { return (x === null || x === undefined) ? '0' : Number(x).toLocaleString('id-ID'); }

    function fillYearSelect(sel, periods, latest, compareYears) {
        if (!sel) return;
        Array.prototype.slice.call(sel.options).forEach(function (o) { sel.removeChild(o); });
        const valid = (Array.isArray(periods) ? periods : []).slice();
        if (valid.length === 0) {
            const o = document.createElement('option');
            o.value = '';
            o.disabled = true;
            o.selected = true;
            o.textContent = 'Data belum tersedia';
            sel.appendChild(o);
            return;
        }
        const latestKey = typeof latest === 'object' && latest !== null ? latest.key : String(latest);
        valid.forEach(function (p) {
            const o = document.createElement('option');
            const val = typeof p === 'object' && p !== null ? p.key : String(p);
            const label = typeof p === 'object' && p !== null ? p.label : getPeriodLabel(val);
            const isLatest = (val === latestKey || (typeof p === 'object' && p !== null && String(p.tahun) === latestKey));
            o.value = val;
            o.textContent = label + (isLatest ? ' (Default)' : '');
            if (isLatest) o.selected = true;
            sel.appendChild(o);
        });
        if (compareYears && compareYears.length > 1) {
            const o = document.createElement('option');
            o.value = 'COMPARE';
            const startLabel = typeof compareYears[0] === 'object' ? compareYears[0].label : getPeriodLabel(compareYears[0]);
            const endLabel = typeof compareYears[compareYears.length - 1] === 'object' ? compareYears[compareYears.length - 1].label : getPeriodLabel(compareYears[compareYears.length - 1]);
            o.textContent = 'Perbandingan ' + compareYears.length + ' Periode (' + startLabel + ' – ' + endLabel + ')';
            sel.appendChild(o);
        }
    }

    const selectMapZoomKap = document.getElementById('selectMapZoomKap');
    const selectDetKap = document.getElementById('selectDetKap');

    kapList.forEach(k => {
        if (selectMapZoomKap) {
            const optMap = document.createElement('option');
            optMap.value = k;
            optMap.textContent = 'Kapanewon ' + k;
            selectMapZoomKap.appendChild(optMap);
        }

        if (selectDetKap) {
            const optDet = document.createElement('option');
            optDet.value = k;
            optDet.textContent = 'Kapanewon ' + k;
            selectDetKap.appendChild(optDet);
        }
    });

    // Label jumlah wilayah kini dihitung dari data, bukan hardcode HTML.
    (function syncWilayahLabels() {
        const kalCount = Object.keys(data.kalurahan || {}).length;
        const sel = document.getElementById('selectMapLevel');
        if (sel) {
            Array.prototype.forEach.call(sel.options, function (o) {
                if (o.value === 'kapanewon') o.textContent = 'Tingkat Kapanewon (' + kapList.length + ')';
                else if (o.value === 'kalurahan') o.textContent = 'Tingkat Kalurahan (' + kalCount + ')';
            });
        }
        const detAll = document.querySelector('#selectDetKap option[value="ALL"]');
        if (detAll) detAll.textContent = '\u2014 Seluruh Sleman (' + kapList.length + ' Kapanewon) \u2014';
    })();

    // Konfigurasi teks judul & sub-judul header utama untuk setiap halaman/tab
    const TAB_HEADER_INFO = {
        'tab-utama': {
            title: 'DASHBOARD PREVALENSI & DATA STUNTING KABUPATEN SLEMAN',
            sub: 'Sistem Pemantauan Geospasial & Analisis Data Berbasis Kapanewon dan Kalurahan'
        },
        'tab-kapanewon': {
            title: 'ANALISIS STUNTING TINGKAT KAPANEWON',
            sub: 'Data Pemantauan Stunting Berdasarkan 17 Kapanewon di Kabupaten Sleman'
        },
        'tab-kalurahan': {
            title: 'ANALISIS STUNTING TINGKAT KALURAHAN',
            sub: 'Peta dan Data Stunting Berbasis Kalurahan di Kabupaten Sleman'
        },
        'tab-determinan': {
            title: 'DETERMINAN PENYEBAB STUNTING',
            sub: 'Faktor Determinan dan Risiko Stunting Berdasarkan Wilayah'
        },
        'tab-pendampingan-krs': {
            title: 'CAKUPAN PENDAMPINGAN KRS OLEH TPK',
            sub: 'Sistem Pemantauan Sasaran dan Pendampingan Keluarga Berisiko Stunting (Catin, Bumil, Bufas, Baduta, Balita) oleh Tim Pendamping Keluarga'
        },
        'tab-sasaran': {
            title: 'FAKTOR RESIKO STUNTING',
            sub: 'Data Sasaran Bumil KEK, Anemia, dan Bayi Berat Lahir Rendah (BBLR) Berdasarkan Kapanewon'
        },
        'tab-kb': {
            title: 'DATA KB PASCA PERSALINAN',
            sub: 'Jumlah Pelayanan Peserta KB Baru Pasca Persalinan Berdasarkan Metode Kontrasepsi'
        },
        'tab-kb-keguguran': {
            title: 'DATA KB PASCA KEGUGURAN',
            sub: 'Jumlah Pelayanan Peserta KB Baru Pasca Keguguran Berdasarkan Metode Kontrasepsi'
        },
        'tab-definisi': {
            title: 'DEFINISI & INFORMASI STUNTING',
            sub: 'Edukasi dan Pemahaman Mengenai Gagal Tumbuh Kembang Anak Balita'
        },
        'tab-peraturan': {
            title: 'REGULASI & KEBIJAKAN STUNTING',
            sub: 'Landasan Hukum dan Peraturan Percepatan Penurunan Stunting'
        },
        'tab-inovasi': {
            title: 'INOVASI PENURUNAN STUNTING',
            sub: 'Program dan Inovasi Unggulan Pemerintah Kabupaten Sleman'
        },
        'tab-berita': {
            title: 'BERITA & PUBLIKASI STUNTING',
            sub: 'Publikasi dan Dokumentasi Pemberitaan Percepatan Penurunan Stunting Kabupaten Sleman'
        },
        'tab-laporan-tpps': {
            title: 'LAPORAN KINERJA TPPS KABUPATEN SLEMAN',
            sub: 'Struktur Organisasi, Progres 8 Aksi Konvergensi, dan Repositori Dokumen'
        }
    };

    // --- PENGISIAN DINAMIS SUMBER DATA FOOTNOTE ---
    function updateSumberDataFootnotes() {
        const sumberMap = (data && data.sumber_data) || {};
        const footnotes = document.querySelectorAll('.stunting-chart-footnote[data-source-key]');
        footnotes.forEach(function (el) {
            const key = el.getAttribute('data-source-key');
            const txtEl = el.querySelector('.source-text');
            if (!txtEl) return;

            let label = '';
            if (sumberMap[key]) {
                label = sumberMap[key];
            } else if (sumberMap.by_code && sumberMap.by_code[key]) {
                label = sumberMap.by_code[key];
            } else {
                label = 'Dinas Kesehatan Kabupaten Sleman';
            }
            txtEl.textContent = label;
        });
    }

    // --- TAB SWITCHER & NAVBAR INTEGRATION ---
    function switchStuntingTab(target, pushHash) {
        if (pushHash === undefined) pushHash = true;
        if (!target) return;
        const pageEl = document.getElementById(target);
        if (!pageEl) return;

        // 1. Aktifkan halaman .stunting-tab-page yang sesuai
        const allTabPages = document.querySelectorAll('.stunting-tab-page');
        allTabPages.forEach(function (p) { p.classList.remove('active'); });
        pageEl.classList.add('active');

        // Update footnote sumber data
        updateSumberDataFootnotes();

        // Scroll mulus ke atas halaman
        try {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        } catch (e) {
            window.scrollTo(0, 0);
        }

        // 1b. Ganti teks judul & sub-judul header utama sesuai menu halaman aktif
        const pageTitleEl = document.getElementById('stuntingPageMainTitle');
        const pageSubEl   = document.getElementById('stuntingPageSubTitle');
        if (pageTitleEl && TAB_HEADER_INFO[target]) {
            pageTitleEl.textContent = TAB_HEADER_INFO[target].title;
            if (pageSubEl && TAB_HEADER_INFO[target].sub) {
                pageSubEl.textContent = TAB_HEADER_INFO[target].sub;
            }
        }

        // 2. Update class .active pada dropdown item atau parent dropdown
        const navTabItems = document.querySelectorAll('.navbar [data-tab], .dropdown-menu [data-tab], [data-tab]');
        navTabItems.forEach(function (item) {
            const isMatch = item.dataset.tab === target;
            item.classList.toggle('active', isMatch);
            item.setAttribute('aria-selected', isMatch ? 'true' : 'false');
        });

        document.querySelectorAll('.navbar .nav-item.dropdown').forEach(function (drop) {
            const toggle = drop.querySelector('.dropdown-toggle');
            const hasActiveItem = drop.querySelector('.dropdown-item.active, [data-tab].active');
            if (toggle) {
                toggle.classList.toggle('active', !!hasActiveItem);
            }
        });

        // Fallback untuk tombol tab in-page jika masih ada
        const tabBtns = document.querySelectorAll('.stunting-tab-btn');
        tabBtns.forEach(function (btn) {
            btn.classList.toggle('active', btn.dataset.tab === target);
        });

        // 3. Update hash URL: history.pushState(null, null, '#' + target)
        if (pushHash) {
            if (window.history && window.history.pushState) {
                window.history.pushState(null, null, '#' + target);
            } else {
                window.location.hash = target;
            }
        }

        // 4. Tutup Bootstrap collapse jika menu mobile sedang terbuka
        const navbarCollapse = document.getElementById('navbarPublicNav');
        if (navbarCollapse && typeof bootstrap !== 'undefined' && bootstrap.Collapse) {
            try {
                const bsCollapse = bootstrap.Collapse.getInstance(navbarCollapse);
                if (bsCollapse && navbarCollapse.classList.contains('show')) {
                    bsCollapse.hide();
                }
            } catch (err) {
                /* noop */
            }
        }

        // 5. Jalankan event trigger yang sudah ada
        if (target === 'tab-utama' && mapObj) {
            setTimeout(function () { mapObj.invalidateSize(); }, 200);
        }
        if ((target === 'tab-pendampingan-krs' || target === 'tab-tpk' || target === 'tab-rekap-tpk') && typeof renderPendampinganKrsPage === 'function') {
            renderPendampinganKrsPage((document.getElementById('selectPendampinganKrsYear') || {}).value || tpkYears[0]);
        }
        
        if (target === 'tab-sasaran' && typeof renderSasaranPage === 'function') {
            const yr = (selectSasaranYear && selectSasaranYear.value) || (sasaranYears && sasaranYears[0]) || 'ALL';
            renderSasaranPage(yr);
        }
        if (target === 'tab-kb' && typeof renderKbPage === 'function') {
            const yrKb = (selectKbYear && selectKbYear.value) || '';
            renderKbPage(yrKb);
        }
        if (target === 'tab-kb-keguguran' && typeof renderKbKeguguranPage === 'function') {
            const yrKbKeguguran = (selectKbKeguguranYear && selectKbKeguguranYear.value) || '';
            renderKbKeguguranPage(yrKbKeguguran);
        }
    }
    window.switchStuntingTab = switchStuntingTab;

    // Event listener untuk menu navbar / dropdown dan link yang mengarah ke #tab-...
    document.querySelectorAll('.navbar [data-tab], .dropdown-item[data-tab], .nav-link[data-tab], a[href*="#tab-"]').forEach(function (link) {
        link.addEventListener('click', function (e) {
            const href = (this.getAttribute('href') || '').trim();
            // Jika link adalah hyperlink ke rute normal, biarkan berpindah URL secara alami
            if (href && !href.startsWith('#') && href !== 'javascript:void(0)') {
                return;
            }
            const target = this.dataset.tab || href.replace(/^.*#/, '');
            if (target && document.getElementById(target)) {
                e.preventDefault();
                switchStuntingTab(target, true);
            }
        });
    });

    // Fallback event listener untuk tombol in-page jika ada
    document.querySelectorAll('.stunting-tab-btn').forEach(function (btn) {
        btn.addEventListener('click', function (e) {
            e.preventDefault();
            switchStuntingTab(this.dataset.tab, true);
        });
    });

    // --- PAGE 1: HALAMAN UTAMA ---
    // Chart & label "3 Tahun Terakhir" memakai daftar tahun AKTIF terbaru
    // (sinkron dengan menu Pengaturan Tahun), bukan hanya tahun ber-data.
    const prev3YrYears = panelYears3.slice(0, 3);
    const elChartPrev3Yr = document.getElementById('chartPrev3Yr');
    if (elChartPrev3Yr) {
        new Chart(elChartPrev3Yr, {
            type: 'line',
            data: {
                labels: prev3YrYears.map(function (y) { return 'Tahun ' + y; }),
                datasets: [{
                    label: 'Prevalensi Stunting (%)',
                    data: prev3YrYears.map(function (y) {
                        const p = kabPrevByYear[y];
                        return p ? Number(p.prevalensi) : null;
                    }),
                    borderColor: '#0284c7',
                    backgroundColor: 'rgba(2, 132, 199, 0.15)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.3,
                    pointRadius: 6,
                    pointBackgroundColor: '#0284c7',
                    spanGaps: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: { y: { grace: '15%' } }
            }
        });
    }
    // Judul chart 3 tahun ikut disinkronkan dari tahun aktif.
    (function syncPrev3YrTitle() {
        const el = document.getElementById('prev3YrTitleRange');
        if (!el) return;
        if (prev3YrYears.length >= 2) {
            el.textContent = ' (' + prev3YrYears[0] + ' \u2013 ' + prev3YrYears[prev3YrYears.length - 1] + ')';
        } else if (prev3YrYears.length === 1) {
            el.textContent = ' (' + prev3YrYears[0] + ')';
        } else {
            el.textContent = '';
        }
    })();

    // KPI & label statis diisi dari data kabupaten/tpk + tahun AKTIF terbaru (sinkron Pengaturan Tahun)
    (function fillKabStatics() {
        ['panelPrev23L', 'panelPrev24L', 'panelPrev25L'].forEach(function (id, i) {
            const y = panelYears3[i];
            setText(id, y !== undefined ? y : '');
        });
        setText('titleKapPenimbangan', 'Cakupan Penimbangan Balita Posyandu (D/S) (%) Per Kapanewon (' + Lpen + ')');
        // Tahun label = kabLatestYear (dari data kabupaten terbaru).
        const labelYear = kabLatestYear;
        if (labelYear !== null) {
            setText('kabPrevTitleYear', labelYear);
            setText('kabTotalTitleYear', labelYear);
            setText('kabNewTitleYear', labelYear);
            setText('panelStuntingL', labelYear);
            setText('panelNewL', labelYear);
            setText('panelPenL', Lpen);
        }
        const cur = labelYear !== null ? (kabPrevByYear[labelYear] || kabPrevByYear[toYearNum(labelYear)]) : null;
        if (cur) {
            setText('kabPrevVal', Number(cur.prevalensi) + '%');
            const curIdx = kabPrevList.findIndex(function (p) { return +p.tahun === toYearNum(labelYear); });
            const prevRow = curIdx > 0 ? kabPrevList[curIdx - 1] : null;
            if (prevRow) {
                const d = Number(cur.prevalensi) - Number(prevRow.prevalensi);
                setText('kabPrevTrend', (d <= 0 ? '\u2193 ' : '\u2191 +') + Math.abs(d).toFixed(2).replace(/\.?0+$/, '') + '%');
                setText('kabPrevSub', (d <= 0 ? 'Turun dari ' : 'Naik dari ') + Number(prevRow.prevalensi) + '% pada tahun ' + prevRow.tahun);
            } else {
                setText('kabPrevTrend', '');
                setText('kabPrevSub', 'Belum ada pembanding tahun sebelumnya');
            }
        } else if (labelYear !== null) {
            setText('kabPrevVal', '-');
            setText('kabPrevTrend', '');
            setText('kabPrevSub', 'Belum ada data prevalensi untuk tahun ' + labelYear);
        }
        const yrNum = toYearNum(labelYear);
        const tot = (data.kabupaten && (data.kabupaten['total_stunting_' + labelYear] !== undefined ? data.kabupaten['total_stunting_' + labelYear] : data.kabupaten['total_stunting_' + yrNum]));
        const newT = (data.kabupaten && (data.kabupaten['total_new_stunting_' + labelYear] !== undefined ? data.kabupaten['total_new_stunting_' + labelYear] : data.kabupaten['total_new_stunting_' + yrNum]));
        const krs = (data.kabupaten && (data.kabupaten['total_krs_' + labelYear] !== undefined ? data.kabupaten['total_krs_' + labelYear] : data.kabupaten['total_krs_' + yrNum]));
        const sasaran = data.kabupaten && data.kabupaten['total_krs_sasaran'];
        setText('kabTotalVal', tot !== undefined ? Number(tot).toLocaleString('id-ID') : '-');
        setText('kabTotalSub', 'Usia 0-59 Bulan di ' + kapList.length + ' Kapanewon');
        if (newT !== undefined) {
            setText('kabNewVal', Number(newT).toLocaleString('id-ID'));
            if (tot) setText('kabNewSub', (Math.round(newT / tot * 1000) / 10) + '% dari total stunting ' + labelYear);
            else setText('kabNewSub', '');
        } else if (labelYear !== null) {
            setText('kabNewVal', '-');
            setText('kabNewSub', 'Belum ada data untuk tahun ' + labelYear);
        }
        if (krs !== undefined) {
            setText('kabKrsVal', Number(krs).toLocaleString('id-ID'));
            if (krs && sasaran) setText('kabKrsSub', (Math.round(krs / sasaran * 10000) / 100) + '% dari ' + Number(sasaran).toLocaleString('id-ID') + ' keluarga sasaran');
        } else {
            setText('kabKrsVal', '-');
        }
        if (Ltpk) {
            setText('tpkTabLabel', Ltpk);
            setText('tpkTableTitle', 'Tabel Cakupan Pendampingan TPK Per Kapanewon (Data s.d. ' + Ltpk + ')');
        } else {
            setText('tpkTabLabel', '');
            setText('tpkTableTitle', 'Tabel Cakupan Pendampingan TPK Per Kapanewon');
        }
    })();

    // Leaflet Map with DYNAMIC TOP-RIGHT INFO TABLE & COLOR LEGEND
    const mapEl = document.getElementById('mapOverview') || document.getElementById('stuntingMap');
    if (mapEl) {
        if (!window.L || typeof window.L.map !== 'function') {
            throw new Error('Leaflet tidak aktif (global L tertimpa library lain)');
        }
        mapObj = L.map(mapEl, { zoomControl: true }).setView([-7.69, 110.37], 11);
        window.__stuntingDash.map = mapObj;
        L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Street_Map/MapServer/tile/{z}/{y}/{x}', {
            attribution: 'Tiles &copy; Esri &mdash; Source: Esri, Maxar, Earthstar Geographics',
            maxZoom: 19
        }).addTo(mapObj);

    function getColor(val) {
        // Acuan RPJMD Kab. Sleman Tahun 2025: Batas Prevalensi 4,36%
        return Number(val) > 4.36 ? '#ef4444' : '#10b981';
    }

    const legendControl = L.control({ position: 'bottomright' });
    legendControl.onAdd = function() {
        const div = L.DomUtil.create('div', 'map-legend-control');
        div.innerHTML = `
            <div class="legend-title">LEGENDA PREVALENSI STUNTING</div>
            <div class="legend-subtitle">Target RPJMD 2025: &le; 4,36%</div>
            <div class="legend-item">
                <div class="legend-box" style="background:#ef4444;"></div>
                <span><strong>&gt; 4,36%</strong> (Di Atas Target RPJMD)</span>
            </div>
            <div class="legend-item">
                <div class="legend-box" style="background:#10b981;"></div>
                <span><strong>&le; 4,36%</strong> (Mencapai Target RPJMD)</span>
            </div>
        `;
        return div;
    };
    legendControl.addTo(mapObj);

    let activeMapLayerGroup = L.layerGroup().addTo(mapObj);
    let mapCurrentLevel = 'kapanewon';
    let mapSelectedKap = 'ALL';

    function updateHoverPanel(props) {
        const titleEl = document.getElementById('panelTitle');
        const prev23El = document.getElementById('panelPrev23');
        const prev24El = document.getElementById('panelPrev24');
        const prev25El = document.getElementById('panelPrev25');
        const stuntingEl = document.getElementById('panelStunting');
        const newStuntingEl = document.getElementById('panelNewStunting');
        const krsEl = document.getElementById('panelKrs');
        const hintEl = document.getElementById('panelHint');

        if (!props) {
            titleEl.textContent = (data.kabupaten && data.kabupaten.nama) ? String(data.kabupaten.nama).toUpperCase() : 'KABUPATEN';
            prev23El.textContent = kabPrevOf(panelYears3[0]);
            prev24El.textContent = kabPrevOf(panelYears3[1]);
            prev25El.textContent = kabPrevOf(panelYears3[2]);
            stuntingEl.textContent = fmtInt(data.kabupaten && (data.kabupaten['total_stunting_' + kabLatestYear] || data.kabupaten['total_stunting_' + toYearNum(LY)]));
            newStuntingEl.textContent = fmtInt(data.kabupaten && (data.kabupaten['total_new_stunting_' + kabLatestYear] || data.kabupaten['total_new_stunting_' + toYearNum(LY)]));
            krsEl.textContent = fmtInt(data.kabupaten && (data.kabupaten['total_krs_' + kabLatestYear] || data.kabupaten['total_krs_' + toYearNum(LY)]));
            const penimbanganEl = document.getElementById('panelPenimbangan');
            const penVals = Object.keys(penBlock.kapanewon || {}).map(function (k) { return Number(penBlock.kapanewon[k]); });
            const penAvg = penVals.length ? (penVals.reduce(function (a, b) { return a + b; }, 0) / penVals.length).toFixed(1) : null;
            if (penimbanganEl) penimbanganEl.textContent = (penAvg !== null) ? penAvg + '%' : '-';
            hintEl.textContent = '💡 Ketuk atau sorot wilayah untuk lihat rincian';
            return;
        }

        const isKap = (mapCurrentLevel === 'kapanewon');
        titleEl.textContent = isKap ? 'KAPANEWON ' + props.nama : props.nama + ' (' + props.kapanewon + ')';
        prev23El.textContent = (getProp(props, 'prevalensi', panelYears3[0]) !== undefined ? getProp(props, 'prevalensi', panelYears3[0]) + '%' : '-');
        prev24El.textContent = (getProp(props, 'prevalensi', panelYears3[1]) !== undefined ? getProp(props, 'prevalensi', panelYears3[1]) + '%' : '-');
        prev25El.textContent = (getProp(props, 'prevalensi', panelYears3[2]) !== undefined ? getProp(props, 'prevalensi', panelYears3[2]) + '%' : '-');
        const stProp = getProp(props, 'stunting', LY);
        const newStProp = getProp(props, 'new_stunting', LY);
        const krsProp = getProp(props, 'krs', LY);
        stuntingEl.textContent = (stProp !== undefined && stProp !== null) ? Number(stProp).toLocaleString('id-ID') : '0';
        newStuntingEl.textContent = (newStProp !== undefined && newStProp !== null) ? Number(newStProp).toLocaleString('id-ID') : '0';
        krsEl.textContent = (krsProp !== undefined && krsProp !== null) ? Number(krsProp).toLocaleString('id-ID') : '0';
        const penimbanganEl = document.getElementById('panelPenimbangan');
        let penProp = getProp(props, 'penimbangan', Lpen);
        if ((penProp === undefined || penProp === null) && !isKap && props.nama) {
            const cleanKey = String(props.nama).trim().toUpperCase();
            if (penBlock && penBlock.kalurahan && penBlock.kalurahan[cleanKey] !== undefined) {
                penProp = penBlock.kalurahan[cleanKey];
            } else if (data.kalurahan && (data.kalurahan[cleanKey] || data.kalurahan[props.nama])) {
                const kObj = data.kalurahan[cleanKey] || data.kalurahan[props.nama];
                penProp = getProp(kObj, 'penimbangan', Lpen);
            }
        }
        if (penimbanganEl) penimbanganEl.textContent = (penProp !== undefined && penProp !== null) ? penProp + '%' : '-';
        
        if (isKap) {
            hintEl.textContent = '💡 Ketuk / klik polygon untuk buka rincian Kalurahan';
        } else {
            hintEl.textContent = '🏡 Level Rincian Kalurahan';
        }
    }

    function renderMap() {
        activeMapLayerGroup.clearLayers();

        let sourceGeoJson = (mapCurrentLevel === 'kapanewon') ? geojsonKap : geojsonKal;
        let features = sourceGeoJson.features;

        if (mapSelectedKap !== 'ALL') {
            if (mapCurrentLevel === 'kapanewon') {
                features = features.filter(f => f.properties.nama.toUpperCase() === mapSelectedKap.toUpperCase());
            } else {
                features = features.filter(f => (f.properties.kapanewon || "").toUpperCase() === mapSelectedKap.toUpperCase());
            }
        }

        const geoLayer = L.geoJSON({ type: "FeatureCollection", features: features }, {
            style: function(f) {
                const val = getProp(f.properties, 'prevalensi', LY) || 0;
                return { fillColor: getColor(val), weight: (mapCurrentLevel === 'kapanewon' ? 2 : 1.5), color: '#334155', fillOpacity: 0.8 };
            },
            onEachFeature: function(f, layer) {
                const p = f.properties;
                const isKap = (mapCurrentLevel === 'kapanewon');
                const areaName = isKap 
                    ? ('Kapanewon ' + (p.nama || '')) 
                    : ((p.nama || '') + (p.kapanewon ? ' (' + p.kapanewon + ')' : ''));

                // Cari nilai prevalensi periode aktif / tahun terbaru
                let prevVal = getProp(p, 'prevalensi', LY);
                let yrLabel = toYearNum(LY);

                if (prevVal === undefined || prevVal === null || prevVal === '') {
                    if (Array.isArray(panelYears3) && panelYears3.length > 0) {
                        for (let i = panelYears3.length - 1; i >= 0; i--) {
                            const testVal = getProp(p, 'prevalensi', panelYears3[i]);
                            if (testVal !== undefined && testVal !== null && testVal !== '') {
                                prevVal = testVal;
                                yrLabel = panelYears3[i];
                                break;
                            }
                        }
                    }
                }

                const prevNum = (prevVal !== undefined && prevVal !== null && prevVal !== '') ? Number(prevVal) : null;
                const prevText = (prevNum !== null && !isNaN(prevNum)) 
                    ? (prevNum.toLocaleString('id-ID', { minimumFractionDigits: 1, maximumFractionDigits: 2 }) + '%') 
                    : '-';
                const statusColor = (prevNum !== null && !isNaN(prevNum)) ? getColor(prevNum) : '#64748b';
                const statusBadge = (prevNum !== null && !isNaN(prevNum))
                    ? (prevNum <= 4.36 
                        ? '<span style="display:inline-block; font-size:10px; background:#dcfce7; color:#15803d; padding:1px 6px; border-radius:4px; font-weight:700;">&le; 4,36% (Target)</span>'
                        : '<span style="display:inline-block; font-size:10px; background:#fee2e2; color:#b91c1c; padding:1px 6px; border-radius:4px; font-weight:700;">&gt; 4,36%</span>')
                    : '';

                // Riwayat tren prevalensi 3 tahun jika tersedia
                let prev3Html = '';
                if (Array.isArray(panelYears3) && panelYears3.length > 0) {
                    const items = panelYears3.map(function(y) {
                        const v = getProp(p, 'prevalensi', y);
                        const vStr = (v !== undefined && v !== null && v !== '') ? (Number(v).toLocaleString('id-ID', { minimumFractionDigits: 1, maximumFractionDigits: 2 }) + '%') : '-';
                        return `<span style="color:#64748b;">${y}: <b style="color:#1e293b;">${vStr}</b></span>`;
                    });
                    prev3Html = `<div style="margin-top:5px; padding-top:4px; border-top:1px dashed #e2e8f0; font-size:11px; display:flex; justify-content:space-between; gap:6px;">${items.join(' ')}</div>`;
                }

                const hintClick = isKap ? '<div style="font-size:10px; color:#64748b; margin-top:4px; font-style:italic;">💡 Ketuk / klik polygon untuk rincian Kalurahan</div>' : '';

                const tooltipHtml = `
                    <div style="min-width: 180px; text-align: left;">
                        <div style="font-weight: 700; font-size: 13px; color: #0f172a; margin-bottom: 4px; display: flex; align-items: center; gap: 6px;">
                            <span style="display:inline-block; width:10px; height:10px; border-radius:50%; background:${statusColor}; flex-shrink:0;"></span>
                            <span style="flex-grow:1;">${areaName}</span>
                        </div>
                        <div style="font-size: 12px; margin-top: 3px; display: flex; align-items: center; justify-content: space-between; gap: 8px;">
                            <span style="color: #64748b;">Prevalensi Stunting${yrLabel ? ' (' + yrLabel + ')' : ''}:</span>
                            <span style="display: inline-flex; align-items: center; gap: 4px;">
                                <strong style="color: ${statusColor}; font-size: 13px;">${prevText}</strong>
                                ${statusBadge}
                            </span>
                        </div>
                        ${prev3Html}
                        ${hintClick}
                    </div>
                `;

                layer.bindTooltip(tooltipHtml, {
                    sticky: true,
                    direction: 'auto',
                    opacity: 0.98,
                    className: 'stunting-leaflet-tooltip'
                });

                layer.on('mouseover', function(e) {
                    layer.setStyle({ weight: 3, color: '#000000', fillOpacity: 0.95 });
                    layer.bringToFront();
                    updateHoverPanel(p);
                });

                layer.on('mouseout', function(e) {
                    // Di layar mobile (<= 768px), pertahankan data di panel agar nyaman dibaca setelah sentuhan
                    if (window.matchMedia && window.matchMedia('(max-width: 768px)').matches) {
                        return;
                    }
                    geoLayer.resetStyle(e.target);
                    updateHoverPanel(null);
                });

                layer.on('click', function() {
                    if (mapCurrentLevel === 'kapanewon') {
                        mapCurrentLevel = 'kalurahan';
                        mapSelectedKap = p.nama;
                        document.getElementById('selectMapLevel').value = 'kalurahan';
                        document.getElementById('selectMapZoomKap').value = p.nama;
                        renderMap();
                    } else {
                        if (typeof geoLayer.eachLayer === 'function') {
                            geoLayer.eachLayer(function(l) { geoLayer.resetStyle(l); });
                        }
                        layer.setStyle({ weight: 3, color: '#000000', fillOpacity: 0.95 });
                        layer.bringToFront();
                        updateHoverPanel(p);
                    }
                });
            }
        });

        activeMapLayerGroup.addLayer(geoLayer);

        if (mapSelectedKap === 'ALL') {
            mapObj.setView([-7.69, 110.37], 11);
        } else if (features.length > 0) {
            mapObj.fitBounds(geoLayer.getBounds(), { padding: [30, 30] });
        }
    }

        renderMap();
        updateHoverPanel(null);

        const elMapLevel = document.getElementById('selectMapLevel');
        if (elMapLevel) {
            elMapLevel.addEventListener('change', function() {
                mapCurrentLevel = this.value;
                renderMap();
                updateHoverPanel(null);
            });
        }

        if (selectMapZoomKap) {
            selectMapZoomKap.addEventListener('change', function() {
                mapSelectedKap = this.value;
                renderMap();
                updateHoverPanel(null);
            });
        }

        const elBtnReset = document.getElementById('btnResetMap');
        if (elBtnReset) {
            elBtnReset.addEventListener('click', function() {
                mapCurrentLevel = 'kapanewon';
                mapSelectedKap = 'ALL';
                if (elMapLevel) elMapLevel.value = 'kapanewon';
                if (selectMapZoomKap) selectMapZoomKap.value = 'ALL';
                renderMap();
                updateHoverPanel(null);
            });
        }

        window.addEventListener('resize', function() {
            if (mapObj) {
                mapObj.invalidateSize();
            }
        });
    }


    // --- PAGE 2: HALAMAN KAPANEWON ---
    const selectKapYear = document.getElementById('selectKapYear');
    let cKapSt, cKapPrev, cKapNew, cKapKrs, cKapPenimbangan;

    function renderKapanewonPage(yearMode) {
        if (cKapSt) cKapSt.destroy();
        if (cKapPrev) cKapPrev.destroy();
        if (cKapNew) cKapNew.destroy();
        if (cKapKrs) cKapKrs.destroy();
        if (cKapPenimbangan) cKapPenimbangan.destroy();

        let stDatasets = [];
        if (yearMode === 'COMPARE') {
            stDatasets = kapCompYears.map(function (y, i) {
                return { label: 'Stunting ' + y, data: kapList.map(function (k) { return getProp(data.kapanewon[k], 'stunting', y) || 0; }), backgroundColor: SERIES_COLORS[i % SERIES_COLORS.length], borderRadius: 4 };
            });
        } else {
            const yr = yearMode;
            stDatasets = [{
                label: `Stunting ${yr}`,
                data: kapList.map(k => getProp(data.kapanewon[k], 'stunting', yr) || 0),
                backgroundColor: '#6366f1',
                borderRadius: 6
            }];
        }
        const elSt = document.getElementById('chartKapStunting');
        if (elSt) {
            cKapSt = new Chart(elSt, {
                type: 'bar',
                data: { labels: kapList, datasets: stDatasets },
                options: { responsive: true, maintainAspectRatio: false }
            });
        }

        let prevDatasets = [];
        if (yearMode === 'COMPARE') {
            prevDatasets = kapCompYears.map(function (y, i) {
                return { label: 'Prevalensi ' + y + ' (%)', data: kapList.map(function (k) { return getProp(data.kapanewon[k], 'prevalensi', y) || 0; }), backgroundColor: SERIES_COLORS2[i % SERIES_COLORS2.length], borderRadius: 4 };
            });
        } else {
            const yr = yearMode;
            prevDatasets = [{
                label: `Prevalensi ${yr} (%)`,
                data: kapList.map(k => getProp(data.kapanewon[k], 'prevalensi', yr) || 0),
                backgroundColor: '#0284c7',
                borderRadius: 6
            }];
        }
        const elPrev = document.getElementById('chartKapPrev');
        if (elPrev) {
            cKapPrev = new Chart(elPrev, {
                type: 'bar',
                data: { labels: kapList, datasets: prevDatasets },
                options: { responsive: true, maintainAspectRatio: false }
            });
        }

        const kapDataList = kapList.map(function (k) { return data.kapanewon[k] || {}; });
        const latestKapNewYear = getLatestMetricYear(kapDataList, 'new_stunting') || LY;
        const latestKapKrsYear = getLatestMetricYear(kapDataList, 'krs') || LY;

        const targetKapYearNew = (yearMode && yearMode !== 'COMPARE' && kapDataList.some(function (d) { return getProp(d, 'new_stunting', yearMode) !== undefined; }))
            ? yearMode
            : latestKapNewYear;

        const targetKapYearKrs = (yearMode && yearMode !== 'COMPARE' && kapDataList.some(function (d) { return getProp(d, 'krs', yearMode) !== undefined; }))
            ? yearMode
            : latestKapKrsYear;

        const labelKapYearNew = getPeriodLabel(targetKapYearNew);
        const labelKapYearKrs = getPeriodLabel(targetKapYearKrs);

        const elNew = document.getElementById('chartKapNew');
        if (elNew) {
            cKapNew = new Chart(elNew, {
                type: 'bar',
                data: {
                    labels: kapList,
                    datasets: [{ label: 'Stunting Baru (' + labelKapYearNew + ')', data: kapList.map(k => getProp(data.kapanewon[k], 'new_stunting', targetKapYearNew) || 0), backgroundColor: '#d97706', borderRadius: 6 }]
                },
                options: { responsive: true, maintainAspectRatio: false }
            });
        }

        const elKrs = document.getElementById('chartKapKrs');
        if (elKrs) {
            cKapKrs = new Chart(elKrs, {
                type: 'bar',
                data: {
                    labels: kapList,
                    datasets: [
                        { label: 'Jumlah KRS (' + labelKapYearKrs + ')', data: kapList.map(k => getProp(data.kapanewon[k], 'krs', targetKapYearKrs) || 0), backgroundColor: '#f87171', borderRadius: 6 },
                        { label: 'Tidak Risiko', data: kapList.map(k => data.kapanewon[k].krs_tidak_berisiko || 0), backgroundColor: '#34d399', borderRadius: 6 }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: { x: { stacked: true }, y: { stacked: true } }
                }
            });
        }

        const penimbanganDataMap = penBlock.kapanewon || {};
        const elPen = document.getElementById('chartKapPenimbangan');
        if (elPen) {
            cKapPenimbangan = new Chart(elPen, {
                type: 'bar',
                data: {
                    labels: kapList,
                    datasets: [{
                        label: 'Cakupan Penimbangan Balita Posyandu (%) (' + Lpen + ')',
                        data: kapList.map(k => {
                            const val = data.kapanewon[k]['penimbangan_' + Lpen] || penimbanganDataMap[k] || penimbanganDataMap[k.toUpperCase()] || 0;
                            return val;
                        }),
                        backgroundColor: '#0284c7',
                        borderRadius: 6
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: { y: { min: 0, max: 100 } }
                }
            });
        }
    }

    if (selectKapYear) {
        fillYearSelect(selectKapYear, kapYears, LY, kapCompYears);
        renderKapanewonPage(String(LY));
        selectKapYear.addEventListener('change', function() {
            renderKapanewonPage(this.value);
        });
    }


    // --- PAGE 3: HALAMAN KALURAHAN ---
    const selectKalKap = document.getElementById('selectKalKap');
    const selectKalYear = document.getElementById('selectKalYear');

    if (selectKalKap) {
        kapList.forEach(k => {
            const opt = document.createElement('option');
            opt.value = k;
            opt.textContent = 'Kapanewon ' + k;
            selectKalKap.appendChild(opt);
        });
    }

    let cKalSt, cKalPrev, cKalNew, cKalKrs, cKalPenimbangan;

    function renderKalurahanPage(selectedKap, yearMode) {
        const matchingEntries = [];
        const cleanSelected = String(selectedKap || '').replace(/^Kapanewon\s+/i, '').trim().toUpperCase();
        Object.keys(data.kalurahan).forEach(kal => {
            const item = data.kalurahan[kal];
            const cleanItemKap = String(item.kapanewon || '').replace(/^Kapanewon\s+/i, '').trim().toUpperCase();
            if (cleanItemKap === cleanSelected) {
                matchingEntries.push({ kal: kal, item: item });
            }
        });

        matchingEntries.sort(function (a, b) {
            var bpsA = (a.item && a.item.kode_bps) ? String(a.item.kode_bps) : getKalBpsCode(a.kal);
            var bpsB = (b.item && b.item.kode_bps) ? String(b.item.kode_bps) : getKalBpsCode(b.kal);
            if (bpsA && bpsB) return bpsA.localeCompare(bpsB);
            if (bpsA) return -1;
            if (bpsB) return 1;
            return String(a.kal).localeCompare(String(b.kal));
        });

        const kalNames = matchingEntries.map(function (e) { return e.kal; });
        const kalDataList = matchingEntries.map(function (e) { return e.item; });

        if (cKalSt) cKalSt.destroy();
        if (cKalPrev) cKalPrev.destroy();
        if (cKalNew) cKalNew.destroy();
        if (cKalKrs) cKalKrs.destroy();
        if (cKalPenimbangan) cKalPenimbangan.destroy();

        const latestKalStYear = getLatestMetricYear(kalDataList, 'stunting') || Lkal;
        const latestKalPrevYear = getLatestMetricYear(kalDataList, 'prevalensi') || Lkal;

        const targetYearSt = (yearMode && yearMode !== 'COMPARE' && kalDataList.some(function (d) {
            const v = getProp(d, 'stunting', yearMode);
            return v !== undefined && v !== null && +v > 0;
        })) ? yearMode : latestKalStYear;

        const targetYearPrev = (yearMode && yearMode !== 'COMPARE' && kalDataList.some(function (d) {
            const v = getProp(d, 'prevalensi', yearMode);
            return v !== undefined && v !== null && +v > 0;
        })) ? yearMode : latestKalPrevYear;

        const labelYearSt = getPeriodLabel(targetYearSt);
        const labelYearPrev = getPeriodLabel(targetYearPrev);

        if (yearMode === 'COMPARE') {
            setText('titleKalStunting', 'Anak Stunting per Kalurahan (Perbandingan 3 Tahun)');
            setText('titleKalPrev', 'Prevalensi Stunting (%) per Kalurahan (Perbandingan 3 Tahun)');
        } else {
            setText('titleKalStunting', 'Anak Stunting per Kalurahan (' + labelYearSt + ')');
            setText('titleKalPrev', 'Prevalensi Stunting (%) per Kalurahan (' + labelYearPrev + ')');
        }

        let stDatasets = [];
        if (yearMode === 'COMPARE') {
            stDatasets = kalCompYears.map(function (y, i) {
                return { label: 'Stunting ' + y, data: kalDataList.map(function (d) { return getProp(d, 'stunting', y) || 0; }), backgroundColor: SERIES_COLORS[i % SERIES_COLORS.length], borderRadius: 4 };
            });
        } else {
            stDatasets = [{
                label: 'Stunting (' + labelYearSt + ')',
                data: kalDataList.map(d => getProp(d, 'stunting', targetYearSt) || 0),
                backgroundColor: '#6366f1',
                borderRadius: 6
            }];
        }
        const elSt = document.getElementById('chartKalStunting');
        if (elSt) {
            cKalSt = new Chart(elSt, {
                type: 'bar',
                data: { labels: kalNames, datasets: stDatasets },
                options: { responsive: true, maintainAspectRatio: false }
            });
        }

        let prevDatasets = [];
        if (yearMode === 'COMPARE') {
            prevDatasets = kalCompYears.map(function (y, i) {
                return { label: 'Prevalensi ' + y + ' (%)', data: kalDataList.map(function (d) { return getProp(d, 'prevalensi', y) || 0; }), backgroundColor: SERIES_COLORS2[i % SERIES_COLORS2.length], borderRadius: 4 };
            });
        } else {
            prevDatasets = [{
                label: 'Prevalensi (%) (' + labelYearPrev + ')',
                data: kalDataList.map(d => getProp(d, 'prevalensi', targetYearPrev) || 0),
                backgroundColor: '#0284c7',
                borderRadius: 6
            }];
        }
        const elPrev = document.getElementById('chartKalPrev');
        if (elPrev) {
            cKalPrev = new Chart(elPrev, {
                type: 'bar',
                data: { labels: kalNames, datasets: prevDatasets },
                options: { responsive: true, maintainAspectRatio: false }
            });
        }

        const latestKalNewYear = getLatestMetricYear(kalDataList, 'new_stunting') || Lkal;
        const latestKalKrsYear = getLatestMetricYear(kalDataList, 'krs') || Lkal;

        const targetYearNew = (yearMode && yearMode !== 'COMPARE' && kalDataList.some(function (d) { return getProp(d, 'new_stunting', yearMode) !== undefined; }))
            ? yearMode
            : latestKalNewYear;

        const targetYearKrs = (yearMode && yearMode !== 'COMPARE' && kalDataList.some(function (d) { return getProp(d, 'krs', yearMode) !== undefined; }))
            ? yearMode
            : latestKalKrsYear;

        const latestKalPenYear = getLatestMetricYear(kalDataList, 'penimbangan') || Lpen;
        const targetYearPen = (yearMode && yearMode !== 'COMPARE' && kalDataList.some(function (d) { return getProp(d, 'penimbangan', yearMode) !== undefined; }))
            ? yearMode
            : latestKalPenYear;

        const labelYearNew = getPeriodLabel(targetYearNew);
        const labelYearKrs = getPeriodLabel(targetYearKrs);
        const labelYearPen = getPeriodLabel(targetYearPen);

        const elNew = document.getElementById('chartKalNew');
        if (elNew) {
            cKalNew = new Chart(elNew, {
                type: 'bar',
                data: {
                    labels: kalNames,
                    datasets: [{ label: 'Stunting Baru (' + labelYearNew + ')', data: kalDataList.map(d => getProp(d, 'new_stunting', targetYearNew) || 0), backgroundColor: '#d97706', borderRadius: 6 }]
                },
                options: { responsive: true, maintainAspectRatio: false }
            });
        }

        const elKrs = document.getElementById('chartKalKrs');
        if (elKrs) {
            cKalKrs = new Chart(elKrs, {
                type: 'bar',
                data: {
                    labels: kalNames,
                    datasets: [{ label: 'Jumlah KRS (' + labelYearKrs + ')', data: kalDataList.map(d => getProp(d, 'krs', targetYearKrs) || 0), backgroundColor: '#dc2626', borderRadius: 6 }]
                },
                options: { responsive: true, maintainAspectRatio: false }
            });
        }

        const titlePen = document.getElementById('titleKalPenimbangan');
        if (titlePen) {
            titlePen.textContent = 'Cakupan Penimbangan Balita Posyandu (D/S) (%) per Kalurahan (' + labelYearPen + ')';
        }

        const elPen = document.getElementById('chartKalPenimbangan');
        if (elPen) {
            cKalPenimbangan = new Chart(elPen, {
                type: 'bar',
                data: {
                    labels: kalNames,
                    datasets: [{
                        label: 'Cakupan Penimbangan Balita Posyandu (%) (' + labelYearPen + ')',
                        data: kalDataList.map(function (d) { return getProp(d, 'penimbangan', targetYearPen) || 0; }),
                        backgroundColor: '#0d9488',
                        borderRadius: 6
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true,
                            max: 100,
                            ticks: {
                                callback: function (v) { return v + '%'; }
                            }
                        }
                    }
                }
            });
        }

        const theadRow = document.querySelector('#tableKalurahan thead tr');
        if (theadRow) {
            let h = '<th>Kalurahan</th>';
            if (yearMode === 'COMPARE') {
                kalCompYears.forEach(function (y) { h += '<th>Stunting ' + y + '</th>'; });
                kalCompYears.forEach(function (y) { h += '<th>Prev ' + y + ' (%)</th>'; });
            } else {
                h += '<th>Stunting (' + labelYearSt + ')</th>';
                h += '<th>Prevalensi (%) (' + labelYearPrev + ')</th>';
            }
            h += '<th>Stunting Baru (' + labelYearNew + ')</th><th>Jumlah KRS (' + labelYearKrs + ')</th><th>Penimbangan Balita Posyandu (%) (' + labelYearPen + ')</th>';
            theadRow.innerHTML = h;
        }
        const tbody = document.getElementById('tbodyKalurahan');
        if (tbody) {
            tbody.innerHTML = '';
            kalNames.forEach((kal, idx) => {
                const item = kalDataList[idx];
                let cells = '<td><strong>' + kal + '</strong></td>';
                if (yearMode === 'COMPARE') {
                    kalCompYears.forEach(function (y, i) {
                        const v = getProp(item, 'stunting', y);
                        cells += (i === kalCompYears.length - 1) ? '<td><strong>' + (v || '-') + '</strong></td>' : '<td>' + (v || '-') + '</td>';
                    });
                    kalCompYears.forEach(function (y, i) {
                        const v = getProp(item, 'prevalensi', y);
                        cells += (i === kalCompYears.length - 1)
                            ? '<td><strong>' + (v ? v + '%' : '-') + '</strong></td>'
                            : '<td>' + (v ? v + '%' : '-') + '</td>';
                    });
                } else {
                    const stVal = getProp(item, 'stunting', targetYearSt);
                    cells += '<td><strong>' + (stVal !== undefined && stVal !== null ? stVal : '-') + '</strong></td>';
                    const prevVal = getProp(item, 'prevalensi', targetYearPrev);
                    cells += '<td><strong>' + (prevVal !== undefined && prevVal !== null ? prevVal + '%' : '-') + '</strong></td>';
                }
                const newKalVal = getProp(item, 'new_stunting', targetYearNew);
                cells += '<td>' + (newKalVal !== undefined && newKalVal !== null ? newKalVal : '-') + '</td>';
                const krsKalVal = getProp(item, 'krs', targetYearKrs);
                cells += '<td>' + (krsKalVal !== undefined && krsKalVal !== null ? Number(krsKalVal).toLocaleString('id-ID') : '-') + '</td>';
                const penKalVal = getProp(item, 'penimbangan', targetYearPen);
                cells += '<td><strong>' + (penKalVal !== undefined && penKalVal !== null ? penKalVal + '%' : '-') + '</strong></td>';

                const tr = document.createElement('tr');
                tr.innerHTML = cells;
                tbody.appendChild(tr);
            });
        }
    }

    if (selectKalKap && selectKalYear) {
        fillYearSelect(selectKalYear, kalYears, Lkal, kalCompYears);
        renderKalurahanPage(kapList[0], String(Lkal));

        selectKalKap.addEventListener('change', function() {
            renderKalurahanPage(this.value, selectKalYear.value);
        });

        selectKalYear.addEventListener('change', function() {
            renderKalurahanPage(selectKalKap.value, this.value);
        });
    }


    // --- PAGE 4: DETERMINAN STUNTING ---
    const selectDetYear = document.getElementById('selectDetYear');
    let cDetUtama, cDetTambahan;

    function renderDeterminanPage(yearMode, selectedKap) {
        const yrNum = toYearNum(yearMode);
        const yrStr = yrNum ? String(yrNum) : '';
        const detData = (data.determinan && (data.determinan[yearMode] || data.determinan[yrStr] || data.determinan[yrNum])) || {};
        const detEmpty = Object.keys(detData).length === 0;
        const detNotice = document.getElementById('detEmptyNotice');
        const detYearSpan = document.getElementById('detEmptyYear');
        if (detNotice) detNotice.style.display = detEmpty ? '' : 'none';
        if (detYearSpan) detYearSpan.textContent = getPeriodLabel(yearMode);
        if (detEmpty) {
            // Bersihkan chart + KPI + tabel agar tidak menampilkan angka basi.
            if (cDetUtama) { cDetUtama.destroy(); cDetUtama = null; }
            if (cDetTambahan) { cDetTambahan.destroy(); cDetTambahan = null; }
            ['kpiRokokVal', 'kpiJknVal', 'kpiJambanVal', 'kpiKekVal'].forEach(function (id) { setText(id, '0'); });
            ['kpiRokokPct', 'kpiJknPct', 'kpiJambanPct', 'kpiKekPct'].forEach(function (id) { setText(id, '0%'); });
            const tb = document.getElementById('tbodyDeterminan');
            if (tb) tb.innerHTML = '<tr><td colspan="11" class="text-center text-muted">Belum ada data determinan untuk ' + getPeriodLabel(yearMode) + '.</td></tr>';
            return;
        }
        
        let totalStunting = 0;
        let sumRokok = 0, sumJkn = 0, sumJamban = 0, sumAir = 0;
        let sumCacing = 0, sumImunisasi = 0, sumKek = 0, sumPenyakit = 0;
        let sumKtd = 0, sumBblr = 0, sumPrematur = 0, sumAsupanInadekuat = 0;

        const filteredKalurahan = [];

        Object.keys(detData).forEach(kal => {
            const d = detData[kal];
            // Prioritas: nama kapanewon resmi (ref_kapanewon.nama via data.kalurahan),
            // fallback ke kecamatan_legacy (warisan sumber lama), lalu puskesmas.
            const parentKap = (data.kalurahan && data.kalurahan[kal] && data.kalurahan[kal].kapanewon)
                || d.kecamatan
                || d.puskesmas;

            if (selectedKap === 'ALL' || (parentKap && parentKap.toUpperCase() === selectedKap.toUpperCase())) {
                const kodeBps = d.kode_bps || (data.kalurahan && data.kalurahan[kal] && data.kalurahan[kal].kode_bps) || getKalBpsCode(kal);
                filteredKalurahan.push({ nama: kal, kapanewon: parentKap, kode_bps: kodeBps, ...d });

                totalStunting += (d.stunting || 0);
                sumRokok += (d.rokok_ada || 0);
                sumJkn += (d.jkn_tidak || 0);
                sumJamban += (d.jamban_tidak || 0);
                sumAir += (d.air_tidak || 0);
                sumCacing += (d.cacing_ya || 0);
                sumImunisasi += (d.imunisasi_tidak || 0);
                sumKek += (d.kek_ya || 0);
                sumPenyakit += (d.penyakit_ada || 0);

                sumKtd += (d.ktd_ya || 0);
                sumBblr += (d.bblr_ya || 0);
                sumPrematur += (d.prematur_ya || 0);
                sumAsupanInadekuat += (d.asupan_inadekuat || 0);
            }
        });

        setText('kpiRokokVal', sumRokok.toLocaleString('id-ID'));
        setText('kpiRokokPct', totalStunting ? ((sumRokok / totalStunting) * 100).toFixed(1) + '%' : '0%');

        setText('kpiJknVal', sumJkn.toLocaleString('id-ID'));
        setText('kpiJknPct', totalStunting ? ((sumJkn / totalStunting) * 100).toFixed(1) + '%' : '0%');

        setText('kpiJambanVal', sumJamban.toLocaleString('id-ID'));
        setText('kpiJambanPct', totalStunting ? ((sumJamban / totalStunting) * 100).toFixed(1) + '%' : '0%');

        setText('kpiKekVal', (sumKek + sumBblr).toLocaleString('id-ID'));
        setText('kpiKekPct', totalStunting ? (((sumKek + sumBblr) / totalStunting) * 100).toFixed(1) + '%' : '0%');

        if (cDetUtama) cDetUtama.destroy();
        if (cDetTambahan) cDetTambahan.destroy();

        const elDetUtama = document.getElementById('chartDetUtama');
        if (elDetUtama) {
            cDetUtama = new Chart(elDetUtama, {
                type: 'bar',
                data: {
                    labels: [
                        'Anggota Merokok',
                        'Tanpa JKN/BPJS',
                        'Tanpa Jamban Sehat',
                        'Tanpa Air Bersih',
                        'Imunisasi Tidak Lengkap',
                        'Riwayat Kecacingan',
                        'Ibu Hamil KEK',
                        'Ada Penyakit Penyerta'
                    ],
                    datasets: [{
                        label: 'Jumlah Balita Stunting Terpapar',
                        data: [sumRokok, sumJkn, sumJamban, sumAir, sumImunisasi, sumCacing, sumKek, sumPenyakit],
                        backgroundColor: [
                            '#d97706', '#dc2626', '#0284c7', '#4f46e5',
                            '#059669', '#ea580c', '#9333ea', '#db2777'
                        ],
                        borderRadius: 6
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } }
                }
            });
        }

        const elDetTambahan = document.getElementById('chartDetTambahan');
        if (elDetTambahan) {
            cDetTambahan = new Chart(elDetTambahan, {
                type: 'bar',
                data: {
                    labels: [
                        'Riwayat BBLR (<2500g)',
                        'Lahir Prematur',
                        'Kehamilan Tidak Diinginkan',
                        'Asupan Gizi Inadekuat'
                    ],
                    datasets: [{
                        label: 'Jumlah Balita Stunting Terpapar',
                        data: [sumBblr, sumPrematur, sumKtd, sumAsupanInadekuat],
                        backgroundColor: ['#4f46e5', '#059669', '#dc2626', '#d97706'],
                        borderRadius: 6
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { legend: { display: false } }
                }
            });
        }

        const tbody = document.getElementById('tbodyDeterminan');
        if (tbody) {
            tbody.innerHTML = '';

            filteredKalurahan.sort((a, b) => {
                const bpsA = a.kode_bps || getKalBpsCode(a.nama);
                const bpsB = b.kode_bps || getKalBpsCode(b.nama);
                if (bpsA && bpsB) return bpsA.localeCompare(bpsB);
                if (bpsA) return -1;
                if (bpsB) return 1;
                return String(a.nama).localeCompare(String(b.nama));
            });

            filteredKalurahan.forEach(d => {
                const tr = document.createElement('tr');
                tr.innerHTML = `
                    <td><strong>${d.kapanewon || d.kecamatan}</strong></td>
                    <td><strong>${d.nama}</strong></td>
                    <td><strong>${d.stunting}</strong></td>
                    <td>${d.rokok_ada}</td>
                    <td>${d.jkn_tidak}</td>
                    <td>${d.jamban_tidak}</td>
                    <td>${d.air_tidak}</td>
                    <td>${d.kek_ya}</td>
                    <td>${d.penyakit_ada}</td>
                    <td>${d.bblr_ya}</td>
                    <td>${d.asupan_inadekuat}</td>
                `;
                tbody.appendChild(tr);
            });
        }
    }

    if (selectDetYear && selectDetKap) {
        fillYearSelect(selectDetYear, detYears, Ldet, null);
        renderDeterminanPage(String(Ldet), 'ALL');

        selectDetYear.addEventListener('change', function() {
            renderDeterminanPage(this.value, selectDetKap.value);
        });

        selectDetKap.addEventListener('change', function() {
            renderDeterminanPage(selectDetYear.value, this.value);
        });
    }


    // --- PAGE 5: TAB TPK & PENDAMPINGAN ---
    // Sumber data: window.STUNTING_DATA.tpk_<Ltpk> (matriks ST95).
    const tpkData = Ltpk ? (data['tpk_' + Ltpk] || {}) : {};
    
    let cKrsCatin, cKrsBumil, cKrsBufas, cKrsBaduta, cKrsBalita;
    function renderPendampinganKrsPage(yearMode) {
        if (!yearMode) return;
        const tpkData = data['tpk_' + yearMode] || data['tpk_' + String(yearMode).split('-')[0]];
        if (!tpkData) return;

        if (cKrsCatin) cKrsCatin.destroy();
        if (cKrsBumil) cKrsBumil.destroy();
        if (cKrsBufas) cKrsBufas.destroy();
        if (cKrsBaduta) cKrsBaduta.destroy();
        if (cKrsBalita) cKrsBalita.destroy();

        let total = { catin_sasaran: 0, catin_pendampingan: 0, bumil_sasaran: 0, bumil_pendampingan: 0, bufas_sasaran: 0, bufas_pendampingan: 0, baduta_sasaran: 0, baduta_pendampingan: 0, balita_sasaran: 0, balita_pendampingan: 0 };
        const tbody = document.getElementById('tbodyPendampinganKrs');
        if(!tbody) return;
        tbody.innerHTML = '';
        
        let catinPctData = [], bumilPctData = [], bufasPctData = [], badutaPctData = [], balitaPctData = [];

        kapList.forEach(k => {
            const row = tpkData[k] || {};
            const sCatin = Number(row.catin_sasaran) || 0;
            const dCatin = Number(row.catin_pendampingan) || 0;
            const sBumil = Number(row.bumil_sasaran) || 0;
            const dBumil = Number(row.bumil_pendampingan) || 0;
            const sBufas = Number(row.bufas_sasaran) || 0;
            const dBufas = Number(row.bufas_pendampingan) || 0;
            const sBaduta = Number(row.baduta_sasaran) || 0;
            const dBaduta = Number(row.baduta_pendampingan) || 0;
            const sBalita = Number(row.balita_sasaran) || 0;
            const dBalita = Number(row.balita_pendampingan) || 0;

            total.catin_sasaran += sCatin; total.catin_pendampingan += dCatin;
            total.bumil_sasaran += sBumil; total.bumil_pendampingan += dBumil;
            total.bufas_sasaran += sBufas; total.bufas_pendampingan += dBufas;
            total.baduta_sasaran += sBaduta; total.baduta_pendampingan += dBaduta;
            total.balita_sasaran += sBalita; total.balita_pendampingan += dBalita;

            const pCatin = sCatin ? (dCatin / sCatin * 100).toFixed(1) : 0;
            const pBumil = sBumil ? (dBumil / sBumil * 100).toFixed(1) : 0;
            const pBufas = sBufas ? (dBufas / sBufas * 100).toFixed(1) : 0;
            const pBaduta = sBaduta ? (dBaduta / sBaduta * 100).toFixed(1) : 0;
            const pBalita = sBalita ? (dBalita / sBalita * 100).toFixed(1) : 0;

            catinPctData.push(pCatin); bumilPctData.push(pBumil); bufasPctData.push(pBufas); badutaPctData.push(pBaduta); balitaPctData.push(pBalita);

            const tr = document.createElement('tr');
            tr.innerHTML = `<td>${k}</td>
                <td class="text-end">${sCatin}</td><td class="text-end">${dCatin}</td><td class="text-end">${pCatin}%</td>
                <td class="text-end">${sBumil}</td><td class="text-end">${dBumil}</td><td class="text-end">${pBumil}%</td>
                <td class="text-end">${sBufas}</td><td class="text-end">${dBufas}</td><td class="text-end">${pBufas}%</td>
                <td class="text-end">${sBaduta}</td><td class="text-end">${dBaduta}</td><td class="text-end">${pBaduta}%</td>
                <td class="text-end">${sBalita}</td><td class="text-end">${dBalita}</td><td class="text-end">${pBalita}%</td>`;
            tbody.appendChild(tr);
        });

        const pTotCatin = total.catin_sasaran ? (total.catin_pendampingan / total.catin_sasaran * 100).toFixed(1) : 0;
        const pTotBumil = total.bumil_sasaran ? (total.bumil_pendampingan / total.bumil_sasaran * 100).toFixed(1) : 0;
        const pTotBufas = total.bufas_sasaran ? (total.bufas_pendampingan / total.bufas_sasaran * 100).toFixed(1) : 0;
        const pTotBaduta = total.baduta_sasaran ? (total.baduta_pendampingan / total.baduta_sasaran * 100).toFixed(1) : 0;
        const pTotBalita = total.balita_sasaran ? (total.balita_pendampingan / total.balita_sasaran * 100).toFixed(1) : 0;

        const trTot = document.createElement('tr');
        trTot.className = 'table-primary fw-bold';
        trTot.innerHTML = `<td>KABUPATEN SLEMAN</td>
            <td class="text-end">${total.catin_sasaran}</td><td class="text-end">${total.catin_pendampingan}</td><td class="text-end">${pTotCatin}%</td>
            <td class="text-end">${total.bumil_sasaran}</td><td class="text-end">${total.bumil_pendampingan}</td><td class="text-end">${pTotBumil}%</td>
            <td class="text-end">${total.bufas_sasaran}</td><td class="text-end">${total.bufas_pendampingan}</td><td class="text-end">${pTotBufas}%</td>
            <td class="text-end">${total.baduta_sasaran}</td><td class="text-end">${total.baduta_pendampingan}</td><td class="text-end">${pTotBaduta}%</td>
            <td class="text-end">${total.balita_sasaran}</td><td class="text-end">${total.balita_pendampingan}</td><td class="text-end">${pTotBalita}%</td>`;
        tbody.appendChild(trTot);

        setText('kpiKrsCatin', pTotCatin + '%'); setText('subKrsCatin', `Sasaran: ${total.catin_sasaran.toLocaleString('id-ID')} | Damping: ${total.catin_pendampingan.toLocaleString('id-ID')}`);
        setText('kpiKrsBumil', pTotBumil + '%'); setText('subKrsBumil', `Sasaran: ${total.bumil_sasaran.toLocaleString('id-ID')} | Damping: ${total.bumil_pendampingan.toLocaleString('id-ID')}`);
        setText('kpiKrsBufas', pTotBufas + '%'); setText('subKrsBufas', `Sasaran: ${total.bufas_sasaran.toLocaleString('id-ID')} | Damping: ${total.bufas_pendampingan.toLocaleString('id-ID')}`);
        setText('kpiKrsBaduta', pTotBaduta + '%'); setText('subKrsBaduta', `Sasaran: ${total.baduta_sasaran.toLocaleString('id-ID')} | Damping: ${total.baduta_pendampingan.toLocaleString('id-ID')}`);
        setText('kpiKrsBalita', pTotBalita + '%'); setText('subKrsBalita', `Sasaran: ${total.balita_sasaran.toLocaleString('id-ID')} | Damping: ${total.balita_pendampingan.toLocaleString('id-ID')}`);

        const makeChart = (id, label, data, color) => {
            const el = document.getElementById(id);
            if (!el) return null;
            return new Chart(el, {
                type: 'bar',
                data: { labels: kapList, datasets: [{ label, data, backgroundColor: color, borderRadius: 6 }] },
                options: { responsive: true, maintainAspectRatio: false, scales: { y: { min: 0, max: 100 } } }
            });
        };
        cKrsCatin = makeChart('chartKrsCatin', 'Pendampingan Catin (%)', catinPctData, '#ef4444');
        cKrsBumil = makeChart('chartKrsBumil', 'Pendampingan Bumil (%)', bumilPctData, '#3b82f6');
        cKrsBufas = makeChart('chartKrsBufas', 'Pendampingan Bufas (%)', bufasPctData, '#22c55e');
        cKrsBaduta = makeChart('chartKrsBaduta', 'Pendampingan Baduta (%)', badutaPctData, '#f59e0b');
        cKrsBalita = makeChart('chartKrsBalita', 'Pendampingan Balita (%)', balitaPctData, '#06b6d4');
    }

    const selectKrsYear = document.getElementById('selectPendampinganKrsYear');
    if (selectKrsYear) {
        fillYearSelect(selectKrsYear, tpkYears, Ltpk || (tpkYears[0] && tpkYears[0].key), null);
        renderPendampinganKrsPage(selectKrsYear.value || (tpkYears[0] && tpkYears[0].key));
        selectKrsYear.addEventListener('change', function() {
            renderPendampinganKrsPage(this.value);
        });
    }


    // --- PAGE 6: FAKTOR RESIKO STUNTING ---
    // Sumber: data Dinas Kesehatan (2023-2025) per Kapanewon.
    // Dropdown "Pilihan Tahun Data" disinkronkan dengan menu Pengaturan Tahun
    // (ref_tahun aktif=1) seperti tab lain, supaya daftar tahun identik.
    // Faktor Resiko Stunting: diutamakan data LIVE dari matriks ST926
    // (lib/StuntingViewData -> data.sasaran), fallback snapshot hardcoded
    // bila backend belum punya (mis. migration belum dijalankan).
    const SASARAN_FALLBACK = [
        { no:1,  name:'MOYUDAN',     kek23:15.19, kek24:12.32, kek25:17.31, anemia23:11.46, anemia24:8.07,  anemia25:14.90, bblr23:7.72,  bblr24:13.23, bblr25:6.75 },
        { no:2,  name:'MINGGIR',     kek23:14.83, kek24:12.79, kek25:20.89, anemia23:18.62, anemia24:13.56, anemia25:33.21, bblr23:8.71,  bblr24:5.96,  bblr25:10.53 },
        { no:3,  name:'SEYEGAN',     kek23:8.86,  kek24:12.07, kek25:12.34, anemia23:5.41,  anemia24:9.49,  anemia25:12.61, bblr23:10.30, bblr24:11.29, bblr25:6.11 },
        { no:4,  name:'GODEAN',      kek23:8.86,  kek24:12.10, kek25:7.49,  anemia23:10.73, anemia24:5.43,  anemia25:16.97, bblr23:10.01, bblr24:4.54,  bblr25:6.09 },
        { no:5,  name:'GAMPING',     kek23:10.34, kek24:14.13, kek25:10.62, anemia23:9.51,  anemia24:6.43,  anemia25:11.39, bblr23:6.51,  bblr24:8.37,  bblr25:7.97 },
        { no:6,  name:'MLATI',       kek23:10.09, kek24:9.50,  kek25:9.09,  anemia23:14.79, anemia24:12.44, anemia25:19.15, bblr23:6.26,  bblr24:6.69,  bblr25:7.05 },
        { no:7,  name:'DEPOK',       kek23:13.40, kek24:11.89, kek25:9.41,  anemia23:11.48, anemia24:11.40, anemia25:16.79, bblr23:6.64,  bblr24:6.15,  bblr25:5.28 },
        { no:8,  name:'BERBAH',      kek23:13.93, kek24:20.96, kek25:13.87, anemia23:16.95, anemia24:21.45, anemia25:21.80, bblr23:12.30, bblr24:9.64,  bblr25:7.53 },
        { no:9,  name:'PRAMBANAN',   kek23:20.58, kek24:21.56, kek25:15.24, anemia23:8.56,  anemia24:15.29, anemia25:17.54, bblr23:4.37,  bblr24:5.67,  bblr25:4.49 },
        { no:10, name:'KALASAN',     kek23:5.83,  kek24:10.50, kek25:9.99,  anemia23:10.28, anemia24:5.94,  anemia25:16.20, bblr23:5.42,  bblr24:6.98,  bblr25:7.38 },
        { no:11, name:'NGEMPLAK',    kek23:12.27, kek24:11.51, kek25:8.375, anemia23:3.91,  anemia24:5.29,  anemia25:27.03, bblr23:7.01,  bblr24:8.72,  bblr25:6.45 },
        { no:12, name:'NGAGLIK',     kek23:12.15, kek24:10.61, kek25:7.65,  anemia23:4.07,  anemia24:7.36,  anemia25:15.61, bblr23:7.54,  bblr24:6.10,  bblr25:3.44 },
        { no:13, name:'SLEMAN',      kek23:8.39,  kek24:6.76,  kek25:6.13,  anemia23:11.16, anemia24:5.98,  anemia25:5.49,  bblr23:8.79,  bblr24:5.80,  bblr25:2.90 },
        { no:14, name:'TEMPEL',      kek23:13.93, kek24:11.95, kek25:13.20, anemia23:8.14,  anemia24:12.63, anemia25:11.86, bblr23:11.10, bblr24:6.44,  bblr25:6.65 },
        { no:15, name:'TURI',        kek23:11.62, kek24:14.63, kek25:13.16, anemia23:3.21,  anemia24:4.96,  anemia25:21.59, bblr23:13.23, bblr24:8.93,  bblr25:9.58 },
        { no:16, name:'PAKEM',       kek23:17.06, kek24:20.32, kek25:20.52, anemia23:9.75,  anemia24:7.89,  anemia25:17.97, bblr23:5.96,  bblr24:10.80, bblr25:10.19 },
        { no:17, name:'CANGKRINGAN', kek23:10.88, kek24:17.55, kek25:13.56, anemia23:11.80, anemia24:10.97, anemia25:22.08, bblr23:11.29, bblr24:7.48,  bblr25:5.96 }
    ];

    // Konversi payload backend -> format baris sasaran (sama dengan fallback).
    function buildSasaranData(raw) {
        if (!raw || typeof raw !== 'object') { return null; }
        const yearKeys = Object.keys(raw).map(Number).filter(function (y) { return y > 0; }).sort(function (a, b) { return a - b; });
        if (!yearKeys.length) { return null; }
        const nameSet = {};
        yearKeys.forEach(function (y) {
            Object.keys(raw[y] || {}).forEach(function (n) { nameSet[n] = true; });
        });
        const names = sortKapBps(Object.keys(nameSet));
        const rows = [];
        names.forEach(function (name, i) {
            const row = { no: i + 1, name: name.toUpperCase() };
            yearKeys.forEach(function (y) {
                const cell = (raw[y] && raw[y][name]) || {};
                const suffix = String(y).slice(2);
                row['kek' + suffix] = (cell.bumil_kek === undefined || cell.bumil_kek === null) ? null : cell.bumil_kek;
                row['anemia' + suffix] = (cell.bumil_anemia === undefined || cell.bumil_anemia === null) ? null : cell.bumil_anemia;
                row['bblr' + suffix] = (cell.bblr === undefined || cell.bblr === null) ? null : cell.bblr;
            });
            rows.push(row);
        });
        return rows;
    }

    const liveSasaran = buildSasaranData(data.sasaran);
    const sasaranData = liveSasaran ? liveSasaran : SASARAN_FALLBACK;
    const sasaranYearsData = [];
    sasaranData.forEach(function (d) {
        Object.keys(d).forEach(function (k) {
            const m = k.match(/^(kek|anemia|bblr)(\d{2})$/);
            if (m) {
                const y = 2000 + Number(m[2]);
                if (sasaranYearsData.indexOf(y) < 0) { sasaranYearsData.push(y); }
            }
        });
    });
    sasaranYearsData.sort(function (a, b) { return b - a; });
    // Dropdown = tahun AKTIF yang memiliki data riil sasaran
    const sasaranYears = (function () {
        const fromPeriods = dedupePeriodsByYear(filterPeriods('sasaran'));
        if (fromPeriods.length > 0) return fromPeriods;
        return filterYearsWithData(tahunAktif, sasaranYearsData).filter(function (y) {
            return periodHasData(y, 'sasaran');
        }).map(getPeriodInfo);
    })();
    let cSasaranKek, cSasaranAnemia, cSasaranBblr;

    function sasaranValue(d, prefix, y) {
        const v = d[prefix + String(y).slice(2)];
        return (v === undefined || v === null) ? null : v;
    }

    function sasaranFmt(v) {
        return (v === null || v === undefined) ? '-' : v;
    }

    function sasaranSeries(prefix, labelBase, yearMode, singleColor) {
        if (yearMode === 'ALL') {
            return sasaranYears.map(function (p, i) {
                const yr = toYearNum(p);
                const lbl = getPeriodLabel(p);
                return {
                    label: labelBase + ' ' + lbl + ' (%)',
                    data: sasaranData.map(function (d) { return sasaranValue(d, prefix, yr); }),
                    backgroundColor: SERIES_COLORS[i % SERIES_COLORS.length],
                    borderRadius: 4
                };
            });
        }
        const yrNum = toYearNum(yearMode);
        const lbl = getPeriodLabel(yearMode);
        return [{
            label: labelBase + ' ' + lbl + ' (%)',
            data: sasaranData.map(function (d) { return sasaranValue(d, prefix, yrNum); }),
            backgroundColor: singleColor,
            borderRadius: 6
        }];
    }

    function renderSasaranPage(yearMode) {
        if (cSasaranKek) cSasaranKek.destroy();
        if (cSasaranAnemia) cSasaranAnemia.destroy();
        if (cSasaranBblr) cSasaranBblr.destroy();
        cSasaranKek = null; cSasaranAnemia = null; cSasaranBblr = null;

        const yrNum = toYearNum(yearMode);
        const namaKap = sasaranData.map(function (d) { return d.name; });
        const tagTahun = (yearMode === 'ALL') ? 'Semua Periode' : getPeriodLabel(yearMode);

        setText('titleSasaranKek', '% Bumil KEK Per Kapanewon (' + tagTahun + ')');
        setText('titleSasaranAnemia', 'BUMIL ANEMIA Per Kapanewon (' + tagTahun + ')');
        setText('titleSasaranBblr', '% BBLR Per Kapanewon (' + tagTahun + ')');

        // 1. % Bumil KEK
        const elKek = document.getElementById('chartSasaranKek');
        if (elKek) {
            cSasaranKek = new Chart(elKek, {
                type: 'bar',
                data: { labels: namaKap, datasets: sasaranSeries('kek', 'Bumil KEK', yearMode, '#dc2626') },
                options: { responsive: true, maintainAspectRatio: false }
            });
        }

        // 2. BUMIL ANEMIA
        const elAnemia = document.getElementById('chartSasaranAnemia');
        if (elAnemia) {
            cSasaranAnemia = new Chart(elAnemia, {
                type: 'bar',
                data: { labels: namaKap, datasets: sasaranSeries('anemia', 'Bumil Anemia', yearMode, '#4f46e5') },
                options: { responsive: true, maintainAspectRatio: false }
            });
        }

        // 3. % BBLR
        const elBblr = document.getElementById('chartSasaranBblr');
        if (elBblr) {
            cSasaranBblr = new Chart(elBblr, {
                type: 'bar',
                data: { labels: namaKap, datasets: sasaranSeries('bblr', 'BBLR', yearMode, '#059669') },
                options: { responsive: true, maintainAspectRatio: false }
            });
        }

        // Tabel rincian: kolom menyesuaikan tahun terpilih
        const theadEl = document.getElementById('theadSasaran');
        const tbodyEl = document.getElementById('tbodySasaran');
        setText('sasaranTableTitle', 'Tabel Faktor Resiko Stunting Per Kapanewon (' + tagTahun + ')');

        if (theadEl) {
            if (yearMode === 'ALL') {
                const thY = sasaranYears.map(function (p) {
                    const lbl = typeof p === 'object' ? (p.tahun + ' S' + p.semester) : String(p);
                    return '<th>' + lbl + '</th>';
                }).join('');
                theadEl.innerHTML =
                    '<tr>' +
                    '<th rowspan="2">NO</th>' +
                    '<th rowspan="2">Kapanewon</th>' +
                    '<th colspan="' + sasaranYears.length + '">% Bumil KEK</th>' +
                    '<th colspan="' + sasaranYears.length + '">BUMIL ANEMIA</th>' +
                    '<th colspan="' + sasaranYears.length + '">% BBLR</th>' +
                    '</tr>' +
                    '<tr>' + thY + thY + thY + '</tr>';
            } else {
                theadEl.innerHTML =
                    '<tr>' +
                    '<th>NO</th>' +
                    '<th>Kapanewon</th>' +
                    '<th>% Bumil KEK</th>' +
                    '<th>BUMIL ANEMIA</th>' +
                    '<th>% BBLR</th>' +
                    '</tr>';
            }
        }

        if (tbodyEl) {
            tbodyEl.innerHTML = '';
            sasaranData.forEach(function (d) {
                let cells = '<td>' + d.no + '</td><td><strong>' + d.name + '</strong></td>';
                if (yearMode === 'ALL') {
                    sasaranYears.forEach(function (p) {
                        const y = toYearNum(p);
                        cells += '<td>' + sasaranFmt(sasaranValue(d, 'kek', y)) + '</td>';
                    });
                    sasaranYears.forEach(function (p) {
                        const y = toYearNum(p);
                        cells += '<td>' + sasaranFmt(sasaranValue(d, 'anemia', y)) + '</td>';
                    });
                    sasaranYears.forEach(function (p) {
                        const y = toYearNum(p);
                        cells += '<td>' + sasaranFmt(sasaranValue(d, 'bblr', y)) + '</td>';
                    });
                } else {
                    cells += '<td>' + sasaranFmt(sasaranValue(d, 'kek', yrNum)) + '</td>';
                    cells += '<td>' + sasaranFmt(sasaranValue(d, 'anemia', yrNum)) + '</td>';
                    cells += '<td>' + sasaranFmt(sasaranValue(d, 'bblr', yrNum)) + '</td>';
                }
                const tr = document.createElement('tr');
                tr.innerHTML = cells;
                tbodyEl.appendChild(tr);
            });
        }
    }

    selectSasaranYear = document.getElementById('selectSasaranYear');
    if (selectSasaranYear) {
        const defaultSasaran = sasaranYears[0] ? (sasaranYears[0].key || sasaranYears[0]) : '';
        fillYearSelect(selectSasaranYear, sasaranYears, defaultSasaran, null);
        if (sasaranYears.length > 0) {
            const o = document.createElement('option');
            o.value = 'ALL';
            o.textContent = 'Semua Periode';
            selectSasaranYear.appendChild(o);
        }
        renderSasaranPage(selectSasaranYear.value || defaultSasaran);
        selectSasaranYear.addEventListener('change', function () {
            renderSasaranPage(this.value);
        });
    }

    // --- PAGE 7 & 8: DATA KB (ST96 & ST97) OPSI 2 (SUB-KOLOM DI-SUM JADI KOLOM TUNGGAL) ---
    // Gunakan var (bukan const/let) agar semua di-hoist dan bebas TDZ
    var kbData    = (data.kb && data.kb.data)  || {};
    var kbKolom   = (data.kb && data.kb.kolom) || {};
    var kbYears   = (function () {
        var fromPeriods = dedupePeriodsByYear(filterPeriods('kb'));
        if (fromPeriods.length > 0) return fromPeriods;
        return Object.keys(kbData).map(Number).filter(function (y) {
            return y > 0 && periodHasData(y, 'kb');
        }).sort(function (a, b) { return b - a; }).map(getPeriodInfo);
    })();
    var selectKbYear = null;

    // Definisi kolom Opsi 2 (header 1 baris, sub-kolom metode kontrasepsi di-SUM)
    var kbColDefs = [
        { label: 'JUMLAH PESERTA', keys: ['total'] },
        { label: 'SUNTIKAN',       keys: ['suntikan', 'suntik_1bln', 'suntik_3komb', 'suntik_3prog'] },
        { label: 'PIL',            keys: ['pil', 'pil_komb', 'pil_prog'] },
        { label: 'KONDOM',         keys: ['kondom'] },
        { label: 'IMPLAN',         keys: ['implan', 'implan_1', 'implan_2'] },
        { label: 'IUD',            keys: ['iud'] },
        { label: 'VASEKTOMI',      keys: ['vasektomi'] },
        { label: 'TUBEKTOMI',      keys: ['tubektomi'] }
    ];

    function sumKbValues(row, keys, prefix) {
        if (!row) return '-';

        // Jika ada key pertama (direct/aggregated key misalnya suntikan, pil, implan) dan bernilai valid, gunakan langsung
        if (keys.length > 1) {
            var firstKey = keys[0];
            var firstVal = (prefix && row[prefix + '.' + firstKey] !== undefined && row[prefix + '.' + firstKey] !== null)
                ? row[prefix + '.' + firstKey]
                : (row[firstKey] !== undefined && row[firstKey] !== null ? row[firstKey] : null);
            if (firstVal !== null && firstVal !== undefined && firstVal !== '') {
                var fn = Number(firstVal);
                if (!isNaN(fn)) return fn;
            }

            // Fallback: jika key pertama null/kosong, jumlahkan sub-keys berikutnya (legacy support)
            var hasSubValue = false;
            var subTotal = 0;
            for (var j = 1; j < keys.length; j++) {
                var sk = keys[j];
                var sVal = (prefix && row[prefix + '.' + sk] !== undefined && row[prefix + '.' + sk] !== null)
                    ? row[prefix + '.' + sk]
                    : (row[sk] !== undefined && row[sk] !== null ? row[sk] : null);
                if (sVal !== null && sVal !== undefined && sVal !== '') {
                    var sn = Number(sVal);
                    if (!isNaN(sn)) {
                        subTotal += sn;
                        hasSubValue = true;
                    }
                }
            }
            return hasSubValue ? subTotal : '-';
        }

        // Single key (misal: total, kondom, iud, vasektomi, tubektomi)
        var k = keys[0];
        var val = (prefix && row[prefix + '.' + k] !== undefined && row[prefix + '.' + k] !== null)
            ? row[prefix + '.' + k]
            : (row[k] !== undefined && row[k] !== null ? row[k] : null);
        if (val !== null && val !== undefined && val !== '') {
            var n = Number(val);
            if (!isNaN(n)) return n;
        }
        return '-';
    }

    function renderKbPage(yearVal) {
        var theadEl     = document.getElementById('theadKb');
        var tbodyEl     = document.getElementById('tbodyKb');
        var tableEl     = document.getElementById('tableKb');
        var placeholder = document.getElementById('kbPlaceholder');
        var titleEl     = document.getElementById('kbTableTitle');

        var safeKolom = kbKolom || {};
        var safeData  = kbData  || {};
        var safeYears = kbYears || [];
        var kolomList = (data.kb && data.kb.kolom_list) || [];

        // Jika belum ada kolom / data — tampilkan placeholder
        if (safeYears.length === 0 || (kolomList.length === 0 && Object.keys(safeKolom).length === 0)) {
            if (tableEl)     tableEl.style.display = 'none';
            if (placeholder) placeholder.style.display = 'block';
            return;
        }

        if (tableEl)     tableEl.style.display = '';
        if (placeholder) placeholder.style.display = 'none';

        var defaultKey = kbYears[0] ? (kbYears[0].key || kbYears[0]) : '';
        var currentKey = yearVal || defaultKey;
        var tahun = toYearNum(currentKey) || toYearNum(defaultKey);
        var labelPeriode = getPeriodLabel(currentKey);
        if (titleEl) titleEl.textContent = 'Tabel Data KB Pasca Persalinan Per Kapanewon — ' + labelPeriode;

        // Header 1 baris tunggal (Opsi 2)
        if (theadEl) {
            var thCols = kbColDefs.map(function (col) {
                return '<th style="text-align: center; vertical-align: middle;">' + col.label + '</th>';
            }).join('');
            theadEl.innerHTML = '<tr>' +
                '<th class="td-center" style="text-align: center; vertical-align: middle; width: 45px;">NO</th>' +
                '<th class="th-kapanewon" style="text-align: left; vertical-align: middle;">Kapanewon</th>' +
                thCols +
                '</tr>';
        }

        // Bangun baris tabel
        var yearData = safeData[tahun] || {};
        var namaList = sortKapBps(Object.keys(yearData));
        if (tbodyEl) {
            tbodyEl.innerHTML = '';
            if (namaList.length === 0) {
                tbodyEl.innerHTML = '<tr><td colspan="10" style="text-align:center;color:#6c757d;">Belum ada data untuk periode ' + labelPeriode + '</td></tr>';
                return;
            }
            namaList.forEach(function (nama, idx) {
                var row = yearData[nama] || {};
                var cells = kbColDefs.map(function (col) {
                    var v = sumKbValues(row, col.keys, 'ST96');
                    return '<td class="td-center" style="text-align: center;">' + v + '</td>';
                }).join('');
                var tr = document.createElement('tr');
                tr.innerHTML = '<td class="td-center" style="text-align: center;">' + (idx + 1) + '</td>' +
                    '<td class="td-kapanewon" style="text-align: left;"><strong>' + nama + '</strong></td>' +
                    cells;
                tbodyEl.appendChild(tr);
            });
        }
    }

    // Init selectKbYear
    selectKbYear = document.getElementById('selectKbYear');
    if (selectKbYear) {
        var defaultKb = kbYears[0] ? (kbYears[0].key || kbYears[0]) : '';
        fillYearSelect(selectKbYear, kbYears, defaultKb, null);
        renderKbPage(selectKbYear.value || defaultKb);
        selectKbYear.addEventListener('change', function () {
            renderKbPage(this.value);
        });
    }

    // --- PAGE 8: DATA KB PASCA KEGUGURAN (ST97) ---
    var kbKeguguranData       = (data.kb_keguguran && data.kb_keguguran.data)  || {};
    var kbKeguguranKolom      = (data.kb_keguguran && data.kb_keguguran.kolom) || {};
    var kbKeguguranYears      = (function () {
        var fromPeriods = dedupePeriodsByYear(filterPeriods('kb_keguguran'));
        if (fromPeriods.length > 0) return fromPeriods;
        return Object.keys(kbKeguguranData).map(Number).filter(function (y) {
            return y > 0 && periodHasData(y, 'kb_keguguran');
        }).sort(function (a, b) { return b - a; }).map(getPeriodInfo);
    })();
    var selectKbKeguguranYear = null;

    function renderKbKeguguranPage(yearVal) {
        var theadEl     = document.getElementById('theadKbKeguguran');
        var tbodyEl     = document.getElementById('tbodyKbKeguguran');
        var tableEl     = document.getElementById('tableKbKeguguran');
        var placeholder = document.getElementById('kbKeguguranPlaceholder');
        var titleEl     = document.getElementById('kbKeguguranTableTitle');

        var safeKolom = kbKeguguranKolom || {};
        var safeData  = kbKeguguranData  || {};
        var safeYears = kbKeguguranYears || [];
        var kolomList = (data.kb_keguguran && data.kb_keguguran.kolom_list) || [];

        // Jika belum ada kolom / data — tampilkan placeholder
        if (safeYears.length === 0 || (kolomList.length === 0 && Object.keys(safeKolom).length === 0)) {
            if (tableEl)     tableEl.style.display = 'none';
            if (placeholder) placeholder.style.display = 'block';
            return;
        }

        if (tableEl)     tableEl.style.display = '';
        if (placeholder) placeholder.style.display = 'none';

        var defaultKey = kbKeguguranYears[0] ? (kbKeguguranYears[0].key || kbKeguguranYears[0]) : '';
        var currentKey = yearVal || defaultKey;
        var tahun = toYearNum(currentKey) || toYearNum(defaultKey);
        var labelPeriode = getPeriodLabel(currentKey);
        if (titleEl) titleEl.textContent = 'Tabel Data KB Pasca Keguguran Per Kapanewon — ' + labelPeriode;

        // Header 1 baris tunggal (Opsi 2)
        if (theadEl) {
            var thCols = kbColDefs.map(function (col) {
                return '<th style="text-align: center; vertical-align: middle;">' + col.label + '</th>';
            }).join('');
            theadEl.innerHTML = '<tr>' +
                '<th class="td-center" style="text-align: center; vertical-align: middle; width: 45px;">NO</th>' +
                '<th class="th-kapanewon" style="text-align: left; vertical-align: middle;">Kapanewon</th>' +
                thCols +
                '</tr>';
        }

        // Bangun baris tabel
        var yearData = safeData[tahun] || {};
        var namaList = sortKapBps(Object.keys(yearData));
        if (tbodyEl) {
            tbodyEl.innerHTML = '';
            if (namaList.length === 0) {
                tbodyEl.innerHTML = '<tr><td colspan="10" style="text-align:center;color:#6c757d;">Belum ada data untuk periode ' + labelPeriode + '</td></tr>';
                return;
            }
            namaList.forEach(function (nama, idx) {
                var row = yearData[nama] || {};
                var cells = kbColDefs.map(function (col) {
                    var v = sumKbValues(row, col.keys, 'ST97');
                    return '<td class="td-center" style="text-align: center;">' + v + '</td>';
                }).join('');
                var tr = document.createElement('tr');
                tr.innerHTML = '<td class="td-center" style="text-align: center;">' + (idx + 1) + '</td>' +
                    '<td class="td-kapanewon" style="text-align: left;"><strong>' + nama + '</strong></td>' +
                    cells;
                tbodyEl.appendChild(tr);
            });
        }
    }

    // Init selectKbKeguguranYear
    selectKbKeguguranYear = document.getElementById('selectKbKeguguranYear');
    if (selectKbKeguguranYear) {
        var defaultKbk = kbKeguguranYears[0] ? (kbKeguguranYears[0].key || kbKeguguranYears[0]) : '';
        fillYearSelect(selectKbKeguguranYear, kbKeguguranYears, defaultKbk, null);
        renderKbKeguguranPage(selectKbKeguguranYear.value || defaultKbk);
        selectKbKeguguranYear.addEventListener('change', function () {
            renderKbKeguguranPage(this.value);
        });
    }

    // Inisialisasi awal pengisian sumber data seluruh footnote
    updateSumberDataFootnotes();

    // Dukung Hash URL atau INITIAL_STUNTING_TAB pada saat halaman pertama kali dimuat
    const initialHash = (window.location.hash || '').replace('#', '');
    if (initialHash && document.getElementById(initialHash) && initialHash.startsWith('tab-')) {
        switchStuntingTab(initialHash, false);
    } else if (window.INITIAL_STUNTING_TAB && document.getElementById(window.INITIAL_STUNTING_TAB)) {
        switchStuntingTab(window.INITIAL_STUNTING_TAB, false);
    } else {
        const firstTab = document.querySelector('.stunting-tab-page');
        if (firstTab && firstTab.id) {
            switchStuntingTab(firstTab.id, false);
        } else if (document.getElementById('tab-utama')) {
            switchStuntingTab('tab-utama', false);
        }
    }

    // Dukung navigasi browser Back/Forward (hashchange)
    if (!window.__stuntingHashBound) {
        window.__stuntingHashBound = true;
        window.addEventListener('hashchange', function () {
            const h = (window.location.hash || '').replace('#', '');
            if (h && document.getElementById(h) && typeof window.switchStuntingTab === 'function') {
                window.switchStuntingTab(h, false);
            }
        });
    }

    window.__stuntingDash.chartIds = Object.keys((window.Chart && Chart.instances) || {})
        .filter(function (id) { return _knownChartIds.indexOf(id) === -1; });
};

window.destroyStuntingDashboard = function () {
    var registry = window.__stuntingDash || null;
    if (registry && registry.chartIds && window.Chart && Chart.instances) {
        registry.chartIds.forEach(function (id) {
            var ch = Chart.instances[id];
            if (ch) { try { ch.destroy(); } catch (e) { /* noop */ } }
        });
    }
    var wrapper = document.querySelector('.stunting-dashboard-wrapper');
    if (wrapper) {
        wrapper.querySelectorAll('canvas').forEach(function (c) {
            try {
                var ch = (window.Chart && typeof Chart.getChart === 'function') ? Chart.getChart(c) : null;
                if (ch) ch.destroy();
            } catch (e) { /* noop */ }
        });
    }
    if (window.__stuntingDash && window.__stuntingDash.map) {
        try { window.__stuntingDash.map.remove(); } catch (e) { /* noop */ }
    }
    window.__stuntingDash = null;
};
