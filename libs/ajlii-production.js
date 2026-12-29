(function () {
	'use strict';

	const ready = function (callback) {
		if (document.readyState === 'loading') {
			document.addEventListener('DOMContentLoaded', callback, { once: true });
		} else {
			callback();
		}
	};

	const textFrom = function (selector, root) {
		const element = (root || document).querySelector(selector);
		return element ? element.textContent.replace(/\s+/g, ' ').trim() : '';
	};

	const pageContext = function () {
		const article = document.querySelector('[data-ajlii-article]');
		const main = article || document.querySelector('main, .page-content, .page, .page-about, .page-contact, .page-privacy, .page-masthead, .page-article, body');
		return {
			title: article ? article.getAttribute('data-article-title') || textFrom('.article-details-fulltitle', article) : document.title,
			abstract: article ? article.getAttribute('data-article-abstract') || textFrom('.article-details-abstract', article) : '',
			text: main ? main.textContent.replace(/\s+/g, ' ').trim().slice(0, 18000) : '',
			url: window.location.href,
			isArticle: Boolean(article)
		};
	};

	const initLoginGuidelines = function () {
		document.addEventListener('click', function (event) {
			document.querySelectorAll('.ajlii-login-guidelines[open]').forEach(function (details) {
				if (!details.contains(event.target)) {
					details.removeAttribute('open');
				}
			});
		});
	};

	const initCountryMap = function () {
		const roots = document.querySelectorAll('[data-ajlii-country-map]');
		if (!roots.length) return;

		const svgNamespace = 'http://www.w3.org/2000/svg';
		const metrics = {
			authors: { attribute: 'authors' },
			readership: { attribute: 'readership' },
			journalReach: { attribute: 'journal-reach' }
		};
		const bounds = { minLon: -27, maxLon: 60, minLat: -36, maxLat: 38, width: 600, height: 555 };
		bounds.scale = Math.min(
			bounds.width / (bounds.maxLon - bounds.minLon),
			bounds.height / (bounds.maxLat - bounds.minLat)
		);
		bounds.offsetX = (bounds.width - (bounds.maxLon - bounds.minLon) * bounds.scale) / 2;
		bounds.offsetY = (bounds.height - (bounds.maxLat - bounds.minLat) * bounds.scale) / 2;

		const parseCsv = function (text) {
			const rows = [];
			let row = [];
			let field = '';
			let quoted = false;
			for (let i = 0; i < text.length; i++) {
				const character = text[i];
				if (quoted) {
					if (character === '"' && text[i + 1] === '"') {
						field += '"';
						i++;
					} else if (character === '"') {
						quoted = false;
					} else {
						field += character;
					}
				} else if (character === '"' && field === '') {
					quoted = true;
				} else if (character === ',') {
					row.push(field.trim());
					field = '';
				} else if (character === '\n') {
					row.push(field.trim());
					rows.push(row);
					row = [];
					field = '';
				} else if (character !== '\r') {
					field += character;
				}
			}
			if (field || row.length) {
				row.push(field.trim());
				rows.push(row);
			}
			if (quoted) throw new Error('CSV data contains an unclosed quoted field.');
			return rows.filter(function (cells) {
				return cells.some(function (cell) { return cell !== ''; });
			});
		};

		const normalizeCountries = function (value) {
			const source = value && value.countries;
			if (!source || (typeof source !== 'object' && !Array.isArray(source))) {
				throw new Error('Data must include a countries object or array.');
			}
			const entries = Array.isArray(source)
				? source.map(function (item) { return [item && item.country, item && item.count]; })
				: Object.entries(source);
			const countries = Object.create(null);
			entries.forEach(function (entry) {
				const code = String(entry[0] || '').trim().toUpperCase();
				const countText = String(entry[1] == null ? '' : entry[1]).trim();
				const count = Number(countText);
				if (!/^[A-Z]{2}$/.test(code) || !/^\d+$/.test(countText) || !Number.isSafeInteger(count)) {
					throw new Error('Country data must use ISO alpha-2 codes and non-negative integer counts.');
				}
				const total = (countries[code] || 0) + count;
				if (!Number.isSafeInteger(total)) throw new Error('Country count exceeds the supported integer range.');
				countries[code] = total;
			});
			const updatedAt = typeof value.updatedAt === 'string' ? value.updatedAt : (typeof value.asOf === 'string' ? value.asOf : '');
			return { countries: countries, updatedAt: updatedAt };
		};

		const parseCsvData = function (text) {
			const rows = parseCsv(text);
			if (!rows.length) throw new Error('CSV data is empty.');
			const headers = rows[0].map(function (header) { return header.toLowerCase(); });
			const countryIndex = headers.indexOf('country');
			const countIndex = headers.indexOf('count');
			if (countryIndex === -1 || countIndex === -1) {
				throw new Error('CSV data needs country and count columns.');
			}
			return normalizeCountries({
				countries: rows.slice(1).map(function (cells) {
					return { country: cells[countryIndex], count: cells[countIndex] };
				})
			});
		};

		const projectRing = function (ring) {
			return ring.map(function (point, index) {
				const x = bounds.offsetX + (point[0] - bounds.minLon) * bounds.scale;
				const y = bounds.offsetY + (bounds.maxLat - point[1]) * bounds.scale;
				return (index === 0 ? 'M' : 'L') + x.toFixed(2) + ' ' + y.toFixed(2);
			}).join(' ') + ' Z';
		};

		const geometryPath = function (geometry) {
			const polygons = geometry.type === 'Polygon' ? [geometry.coordinates] : geometry.coordinates;
			return polygons.map(function (polygon) {
				return polygon.map(projectRing).join(' ');
			}).join(' ');
		};

		const createSvgElement = function (name) {
			return document.createElementNS(svgNamespace, name);
		};

		roots.forEach(function (root) {
			const svg = root.querySelector('[data-map-svg]');
			const layer = root.querySelector('[data-map-layer]');
			const status = root.querySelector('[data-map-status]');
			const totalSummary = root.querySelector('[data-map-total]');
			const countryCountSummary = root.querySelector('[data-map-country-count]');
			const leadingCountrySummary = root.querySelector('[data-map-leading-country]');
			const filterInput = root.querySelector('[data-map-country-filter]');
			const chart = root.querySelector('[data-map-chart]');
			const chartTitle = root.querySelector('[data-map-chart-title]');
			const table = root.querySelector('[data-map-table]');
			const tableTitle = root.querySelector('[data-map-table-title]');
			const metricButtons = root.querySelectorAll('[data-map-metric]');
			const viewButtons = root.querySelectorAll('[data-map-view]');
			const viewPanels = root.querySelectorAll('[data-map-view-panel]');
			const featuresByCode = Object.create(null);
			let dataByCode = Object.create(null);
			let dataUpdatedAt = '';
			let currentMetric = 'authors';
			let zoom = 1;
			let requestVersion = 0;

			const setStatus = function (message) {
				status.textContent = message;
			};

			const configFor = function (metric) {
				return {
					format: root.getAttribute('data-map-' + metric + '-format') || 'json',
					url: root.getAttribute('data-map-' + metric + '-url') || ''
				};
			};

			const updateZoom = function () {
				const width = bounds.width / zoom;
				const height = bounds.height / zoom;
				svg.setAttribute('viewBox', [
					(bounds.width - width) / 2,
					(bounds.height - height) / 2,
					width,
					height
				].join(' '));
			};

			const renderCountries = function () {
				const allValues = Object.keys(dataByCode).filter(function (code) {
					return Boolean(featuresByCode[code]);
				});
				const maximum = allValues.reduce(function (max, code) {
					return Math.max(max, dataByCode[code]);
				}, 0);
				const query = filterInput.value.trim().toLocaleLowerCase();
				Object.keys(featuresByCode).forEach(function (code) {
					const path = featuresByCode[code].path;
					const matchesFilter = !query || (featuresByCode[code].name + ' ' + code).toLocaleLowerCase().includes(query);
					path.setAttribute('data-filter-match', String(matchesFilter));
					if (!Object.prototype.hasOwnProperty.call(dataByCode, code)) {
						path.setAttribute('data-value-bin', 'missing');
					} else {
						const bin = maximum > 0 ? Math.max(1, Math.ceil(dataByCode[code] / maximum * 5)) : 0;
						path.setAttribute('data-value-bin', String(bin));
					}
				});

				const values = allValues.filter(function (code) {
					return !query || (featuresByCode[code].name + ' ' + code).toLocaleLowerCase().includes(query);
				});
				values.sort(function (left, right) {
					return dataByCode[right] - dataByCode[left] || featuresByCode[left].name.localeCompare(featuresByCode[right].name);
				});

				chart.textContent = '';
				table.textContent = '';
				const total = values.reduce(function (sum, code) {
					if (sum === null) return null;
					const next = sum + dataByCode[code];
					return Number.isSafeInteger(next) ? next : null;
				}, 0);
				totalSummary.textContent = total !== null ? total.toLocaleString() : '-';
				countryCountSummary.textContent = values.length ? values.length.toLocaleString() : '-';
				leadingCountrySummary.textContent = values.length ? featuresByCode[values[0]].name : '-';

				values.forEach(function (code) {
					const count = dataByCode[code];
					const name = featuresByCode[code].name;
					const item = document.createElement('li');
					const label = document.createElement('span');
					const amount = document.createElement('strong');
					const track = document.createElement('span');
					const fill = document.createElement('span');
					item.className = 'ajlii-country-map-chart-item';
					label.textContent = name;
					amount.textContent = count.toLocaleString();
					track.className = 'ajlii-country-map-chart-track';
					fill.className = 'ajlii-country-map-chart-fill';
					fill.style.width = (maximum > 0 ? (count / maximum * 100) : 0) + '%';
					track.setAttribute('aria-hidden', 'true');
					track.appendChild(fill);
					item.appendChild(label);
					item.appendChild(amount);
					item.appendChild(track);
					chart.appendChild(item);

					const row = document.createElement('tr');
					const countryCell = document.createElement('th');
					const codeCell = document.createElement('td');
					const countCell = document.createElement('td');
					countryCell.scope = 'row';
					countryCell.textContent = name;
					codeCell.textContent = code;
					countCell.textContent = count.toLocaleString();
					row.appendChild(countryCell);
					row.appendChild(codeCell);
					row.appendChild(countCell);
					table.appendChild(row);
				});

				const metricLabel = root.querySelector('[data-map-metric="' + currentMetric + '"]').textContent.trim();
				chartTitle.textContent = metricLabel;
				tableTitle.textContent = metricLabel;
				if (!allValues.length) {
					setStatus('No African country records were returned for ' + metricLabel.toLowerCase() + '.');
					return;
				}
				if (!values.length) {
					setStatus(root.getAttribute('data-map-filter-empty'));
					return;
				}
				const dateText = dataUpdatedAt ? ' Data updated: ' + dataUpdatedAt + '.' : '';
				setStatus(metricLabel + ': showing ' + values.length + ' of ' + allValues.length + ' countries.' + dateText);
			};

			const loadMetric = async function (metric) {
				const version = ++requestVersion;
				currentMetric = metric;
				metricButtons.forEach(function (button) {
					button.setAttribute('aria-pressed', String(button.getAttribute('data-map-metric') === metric));
				});
				const metricLabel = root.querySelector('[data-map-metric="' + metric + '"]').textContent.trim();
				chartTitle.textContent = metricLabel;
				tableTitle.textContent = metricLabel;
				const config = configFor(metrics[metric].attribute);
				dataByCode = Object.create(null);
				dataUpdatedAt = '';
				renderCountries();
				if (!config.url) {
					setStatus('No data source is configured for ' + metricLabel.toLowerCase() + '. Set its source and URL in the theme settings.');
					return;
				}

				setStatus('Loading ' + metricLabel.toLowerCase() + ' data…');
				try {
					const response = await window.fetch(config.url, {
						credentials: /^https?:\/\//i.test(config.url) ? 'omit' : 'same-origin',
						headers: { Accept: config.format === 'csv' ? 'text/csv, text/plain' : 'application/json' },
						cache: 'no-store',
						referrerPolicy: 'no-referrer'
					});
					if (!response.ok) throw new Error('The country data endpoint returned HTTP ' + response.status + '.');
					const parsed = config.format === 'csv'
						? parseCsvData(await response.text())
						: normalizeCountries(await response.json());
					if (version !== requestVersion) return;
					dataByCode = parsed.countries;
					dataUpdatedAt = parsed.updatedAt;
					renderCountries();
				} catch (error) {
					if (version !== requestVersion) return;
					console.error('AJLII country map data could not be loaded.', error);
					dataByCode = Object.create(null);
					dataUpdatedAt = '';
					renderCountries();
					setStatus('Could not load ' + metricLabel.toLowerCase() + ' data: ' + error.message);
				}
			};

			metricButtons.forEach(function (button) {
				button.addEventListener('click', function () {
					loadMetric(button.getAttribute('data-map-metric'));
				});
			});
			filterInput.addEventListener('input', renderCountries);
			viewButtons.forEach(function (button) {
				button.addEventListener('click', function () {
					const view = button.getAttribute('data-map-view');
					viewButtons.forEach(function (viewButton) {
						viewButton.setAttribute('aria-pressed', String(viewButton === button));
					});
					viewPanels.forEach(function (panel) {
						panel.hidden = panel.getAttribute('data-map-view-panel') !== view;
					});
				});
			});
			root.querySelector('[data-map-zoom-in]').addEventListener('click', function () {
				zoom = Math.min(5, zoom * 1.25);
				updateZoom();
			});
			root.querySelector('[data-map-zoom-out]').addEventListener('click', function () {
				zoom = Math.max(1, zoom / 1.25);
				updateZoom();
			});
			root.querySelector('[data-map-zoom-reset]').addEventListener('click', function () {
				zoom = 1;
				updateZoom();
			});

			window.fetch(root.getAttribute('data-map-shapes-url'), { credentials: 'same-origin' })
				.then(function (response) {
					if (!response.ok) throw new Error('Map boundary data returned HTTP ' + response.status + '.');
					return response.json();
				})
				.then(function (geoJson) {
					if (!geoJson || !Array.isArray(geoJson.features)) throw new Error('Map boundary data is not a GeoJSON feature collection.');
					geoJson.features.forEach(function (feature) {
						const code = String(feature.properties && feature.properties.iso || '').toUpperCase();
						const name = String(feature.properties && feature.properties.name || code);
						if (!/^[A-Z]{2}$/.test(code) || !feature.geometry || !['Polygon', 'MultiPolygon'].includes(feature.geometry.type)) return;
						const path = createSvgElement('path');
						path.setAttribute('d', geometryPath(feature.geometry));
						path.setAttribute('data-country-code', code);
						path.setAttribute('data-value-bin', 'missing');
						path.setAttribute('aria-hidden', 'true');
						layer.appendChild(path);
						featuresByCode[code] = { path: path, name: name };
					});
					loadMetric(currentMetric);
				})
				.catch(function (error) {
					console.error('AJLII country map boundaries could not be loaded.', error);
					setStatus('Could not load country map boundaries: ' + error.message);
				});
		});
	};

	const initLoginModal = function () {
		const modalElement = document.getElementById('loginModal');
		const modalApi = window.bootstrap && window.bootstrap.Modal;
		if (!modalElement || !modalApi) return;

		const openers = document.querySelectorAll('[data-ajlii-login-open], .nmi_type_user_login > a, .nmi_type_user_login a');
		const open = function (event) {
			event.preventDefault();
			event.stopImmediatePropagation();
			const modal = modalApi.getOrCreateInstance ? modalApi.getOrCreateInstance(modalElement) : new modalApi(modalElement);
			modal.show();
			const username = modalElement.querySelector('input[name="username"], input[type="text"], input[type="email"]');
			if (username) {
				window.setTimeout(function () {
					username.focus();
				}, 200);
			}
		};

		openers.forEach(function (opener) {
			if (opener.dataset.productionLoginModal === 'true') return;
			opener.dataset.productionLoginModal = 'true';
			opener.setAttribute('aria-haspopup', 'dialog');
			opener.setAttribute('aria-controls', 'loginModal');
			opener.addEventListener('click', open, true);
		});
	};

	const initHeaderSearch = function () {
		document.querySelectorAll('[data-ajlii-header-search]').forEach(function (form) {
			if (form.dataset.productionSearch === 'true') return;
			form.dataset.productionSearch = 'true';
			const scope = form.querySelector('[data-ajlii-search-scope]');
			const query = form.querySelector('[data-ajlii-search-query]');
			if (!scope || !query) return;

			form.addEventListener('submit', function () {
				form.querySelectorAll('[data-ajlii-generated-search-field]').forEach(function (input) {
					input.remove();
				});
				const field = scope.value || 'query';
				query.name = field === 'authors' || field === 'discipline' || field === 'subject' || field === 'indexTerms' ? field : 'query';
				if (field === 'issues') {
					const issueHint = document.createElement('input');
					issueHint.type = 'hidden';
					issueHint.name = 'title';
					issueHint.value = query.value;
					issueHint.setAttribute('data-ajlii-generated-search-field', 'true');
					form.appendChild(issueHint);
				}
			});
		});
	};

	const initSearchExports = function () {
		const page = document.querySelector('.page-search');
		if (!page) return;

		const records = function () {
			return Array.from(page.querySelectorAll('[data-ajlii-search-export]')).map(function (item) {
				return {
					title: item.getAttribute('data-export-title') || '',
					url: item.getAttribute('data-export-url') || '',
					date: item.getAttribute('data-export-date') || '',
					doi: item.getAttribute('data-export-doi') || '',
					authors: Array.from(item.querySelectorAll('[data-search-export-author]')).map(function (author) {
						return author.textContent.trim();
					}).filter(Boolean)
				};
			});
		};

		const searchCriteria = function () {
			const form = page.querySelector('.form-search');
			if (!form) return { text: '', url: window.location.href };
			const queryEntries = Array.from(new FormData(form).entries()).filter(function (entry) {
				return typeof entry[1] === 'string' && entry[1].trim() !== '';
			});
			const visibleEntries = Array.from(form.elements).filter(function (element) {
				return element.name && element.type !== 'hidden' && element.type !== 'submit' && element.value.trim() !== '';
			}).map(function (element) {
				return [element.name, element.value.trim()];
			});
			const text = visibleEntries.map(function (entry) {
				return entry[0] + ': ' + entry[1].trim();
			}).join('\n');
			const url = new URL(form.action, window.location.href);
			url.search = new URLSearchParams(queryEntries).toString();
			return { text: text, url: url.toString() };
		};

		const download = function (filename, content, mimeType) {
			const blob = new Blob([content], { type: mimeType });
			const url = URL.createObjectURL(blob);
			const link = document.createElement('a');
			link.href = url;
			link.download = filename;
			document.body.appendChild(link);
			link.click();
			link.remove();
			window.setTimeout(function () {
				URL.revokeObjectURL(url);
			}, 0);
		};

		const csvCell = function (value) {
			let text = String(value || '');
			if (/^[\u0000-\u0020]*[=+\-@]/.test(text)) text = "'" + text;
			return '"' + text.replace(/"/g, '""') + '"';
		};

		const singleLine = function (value) {
			return String(value || '').replace(/[\u0000-\u001f\u007f]+/g, ' ').trim();
		};

		const doiValue = function (value) {
			return String(value || '').replace(/^https?:\/\/(?:dx\.)?doi\.org\//i, '');
		};

		const bibtexValue = function (value) {
			return singleLine(value).replace(/\\/g, '\\\\').replace(/[{}]/g, '\\$&');
		};

		page.addEventListener('click', function (event) {
			const button = event.target.closest('[data-search-export]');
			if (!button || !page.contains(button)) return;
			const format = button.getAttribute('data-search-export');
			if (format === 'print') {
				window.print();
				return;
			}

			const items = records();
			const criteria = searchCriteria();
			if (format === 'query') {
				download('ajlii-search-criteria.txt', 'AJLII search criteria\n\n' + (criteria.text || 'No filters entered') + '\n\nSearch URL\n' + criteria.url + '\n', 'text/plain;charset=utf-8');
				return;
			}
			if (!items.length) return;

			if (format === 'csv') {
				const rows = [['Search criteria', 'Title', 'Authors', 'DOI', 'Publication date', 'URL']];
				items.forEach(function (item) {
					rows.push([criteria.text, item.title, item.authors.join('; '), doiValue(item.doi), item.date, item.url]);
				});
				download('ajlii-search-results.csv', '\ufeff' + rows.map(function (row) {
					return row.map(csvCell).join(',');
				}).join('\r\n'), 'text/csv;charset=utf-8');
				return;
			}
			if (format === 'ris') {
				const output = items.map(function (item) {
					const lines = ['TY  - JOUR'];
					item.authors.forEach(function (author) { lines.push('AU  - ' + singleLine(author)); });
					if (item.title) lines.push('TI  - ' + singleLine(item.title));
					if (item.date) lines.push('PY  - ' + item.date.slice(0, 4));
					if (item.doi) lines.push('DO  - ' + singleLine(doiValue(item.doi)));
					if (item.url) lines.push('UR  - ' + singleLine(item.url));
					if (criteria.text) lines.push('N1  - AJLII search criteria: ' + singleLine(criteria.text));
					lines.push('ER  - ');
					return lines.join('\r\n');
				});
				download('ajlii-search-results.ris', output.join('\r\n\r\n'), 'application/x-research-info-systems;charset=utf-8');
				return;
			}
			if (format === 'bibtex') {
				const output = items.map(function (item, index) {
					const keySource = doiValue(item.doi) || item.title || 'article-' + (index + 1);
					const key = keySource.toLowerCase().replace(/[^a-z0-9]+/g, '').slice(0, 40) || 'article' + (index + 1);
					const fields = ['  title = {' + bibtexValue(item.title) + '}'];
					if (item.authors.length) fields.push('  author = {' + bibtexValue(item.authors.join(' and ')) + '}');
					if (item.date) fields.push('  year = {' + item.date.slice(0, 4) + '}');
					if (item.doi) fields.push('  doi = {' + bibtexValue(doiValue(item.doi)) + '}');
					if (item.url) fields.push('  url = {' + bibtexValue(item.url) + '}');
					if (criteria.text) fields.push('  note = {AJLII search criteria: ' + bibtexValue(criteria.text.replace(/[\r\n]+/g, '; ')) + '}');
					return '@article{' + key + ',\n' + fields.join(',\n') + '\n}';
				});
				download('ajlii-search-results.bib', output.join('\n\n'), 'application/x-bibtex;charset=utf-8');
				return;
			}
			if (format === 'csl') {
				const output = items.map(function (item, index) {
					const record = {
						id: doiValue(item.doi) || item.url || 'ajlii-' + (index + 1),
						type: 'article-journal',
						title: item.title,
						author: item.authors.map(function (author) { return { literal: author }; })
					};
					if (item.date && /^\d{4}/.test(item.date)) record.issued = { 'date-parts': [[Number(item.date.slice(0, 4))]] };
					if (item.doi) record.DOI = doiValue(item.doi);
					if (item.url) record.URL = item.url;
					if (criteria.text) record.note = 'AJLII search criteria: ' + criteria.text.replace(/[\r\n]+/g, '; ');
					return record;
				});
				download('ajlii-search-results.json', JSON.stringify(output, null, 2), 'application/vnd.citationstyles.csl+json;charset=utf-8');
			}
		});
	};

	const initAltmetric = function () {
		document.querySelectorAll('[data-ajlii-altmetric]').forEach(function (root) {
			const status = root.querySelector('[data-altmetric-status]');
			const counts = root.querySelector('[data-altmetric-counts]');
			if (!status || !counts) return;

			const unavailable = status.getAttribute('data-unavailable') || '';
			const endpoint = root.getAttribute('data-endpoint') || '';
			const doiUrl = root.getAttribute('data-doi-url') || '';
			let doi = '';
			try {
				doi = decodeURIComponent(new URL(doiUrl, window.location.href).pathname.replace(/^\/+/, ''));
			} catch (error) {
				status.textContent = unavailable;
				return;
			}
			if (!doi) {
				status.textContent = unavailable;
				return;
			}

			let requestUrl;
			try {
				if (endpoint.indexOf('{doi}') !== -1) {
					requestUrl = endpoint.replace(/\{doi\}/g, encodeURIComponent(doi));
				} else {
					const parsedEndpoint = new URL(endpoint, window.location.href);
					parsedEndpoint.searchParams.set('doi', doi);
					requestUrl = parsedEndpoint.toString();
				}
				if (new URL(requestUrl, window.location.href).protocol !== 'https:') throw new Error('HTTPS required');
			} catch (error) {
				status.textContent = unavailable;
				return;
			}

			fetch(requestUrl, { credentials: 'omit', headers: { Accept: 'application/json' }, referrerPolicy: 'no-referrer' })
				.then(function (response) {
					if (!response.ok) throw new Error('Altmetric endpoint returned an error');
					return response.json();
				})
				.then(function (data) {
					const rows = [];
					const rawScore = data && data.score;
					const score = Number(rawScore);
					if (rawScore !== null && rawScore !== undefined && rawScore !== '' && Number.isFinite(score) && score >= 0) rows.push(['Score', String(score)]);
					const sourceCounts = data && (data.cited_by_posts_count || data.counts);
					if (sourceCounts && typeof sourceCounts === 'object' && !Array.isArray(sourceCounts)) {
						Object.keys(sourceCounts).sort().forEach(function (source) {
							const rawCount = sourceCounts[source];
							if (rawCount === null || rawCount === undefined || rawCount === '') return;
							const count = Number(rawCount);
							if (!Number.isFinite(count) || count < 0) return;
							const label = source.replace(/[_-]+/g, ' ').replace(/\b\w/g, function (letter) { return letter.toUpperCase(); });
							rows.push([label, String(count)]);
						});
					}
					counts.replaceChildren();
					rows.forEach(function (row) {
						const term = document.createElement('dt');
						const value = document.createElement('dd');
						term.textContent = row[0];
						value.textContent = row[1];
						counts.append(term, value);
					});
					counts.hidden = rows.length === 0;
					status.textContent = rows.length ? '' : (status.getAttribute('data-empty') || '');
				})
				.catch(function () {
					status.textContent = unavailable;
					counts.hidden = true;
				});
		});
	};

	const initCitationMonitor = function () {
		const marker = document.querySelector('[data-ajlii-citation-monitor]');
		if (!marker) return;
		let sent = false;
		const send = function () {
			const consent = window.ajliiCookieConsent && window.ajliiCookieConsent.get();
			if (sent || !consent || !consent.performance) return;
			sent = true;
			const referrer = document.referrer || '';
			const source = referrer.replace(/^https?:\/\//i, '').split(/[/?#]/, 1)[0];
			fetch(marker.getAttribute('data-monitor-url'), {
				method: 'POST',
				credentials: 'omit',
				headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
				referrerPolicy: 'no-referrer',
				keepalive: true,
				body: JSON.stringify({
					url: window.location.href,
					title: document.title,
					referrer: referrer,
					source: source,
					userAgent: navigator.userAgent,
					timestamp: new Date().toISOString()
				})
			}).then(function (response) {
				if (!response.ok) throw new Error('Citation monitor endpoint returned an error');
			}).catch(function (error) {
				console.error('AJLII citation monitor request failed', error);
			});
		};
		if (window.ajliiCookieConsent) send();
		window.addEventListener('ajlii:cookieConsent', send);
	};

	const initCookieConsent = function () {
		const widget = document.querySelector('[data-ajlii-cookie-consent]');
		const settingsButtons = document.querySelectorAll('[data-cookie-settings]');
		const storageKey = 'ajliiCookieConsent.v1';
		const defaults = { necessary: true, performance: false, functional: false, targeting: false, updatedAt: null };
		if (!widget) return;
		const banner = widget.querySelector('.ajlii-cookie-banner');
		const modal = widget.querySelector('[data-cookie-modal]');
		let lastSettingsTrigger = null;

		const storedValue = function () {
			try {
				return sessionStorage.getItem(storageKey);
			} catch (error) {
				return null;
			}
		};

		const focusSettingsControl = function () {
			const available = function (button) {
				return button && !button.closest('[hidden]');
			};
			if (available(lastSettingsTrigger)) {
				lastSettingsTrigger.focus();
				return;
			}
			const fallback = Array.from(settingsButtons).find(available);
			if (fallback) fallback.focus();
		};

		const read = function () {
			try {
				return Object.assign({}, defaults, JSON.parse(storedValue()) || {});
			} catch (error) {
				return Object.assign({}, defaults);
			}
		};

		let state = read();

		const syncInputs = function () {
			widget.querySelectorAll('[data-cookie-category]').forEach(function (input) {
				input.checked = Boolean(state[input.getAttribute('data-cookie-category')]);
			});
		};

		const publish = function () {
			document.documentElement.dataset.ajliiPerformanceCookies = state.performance ? 'accepted' : 'declined';
			document.documentElement.dataset.ajliiFunctionalCookies = state.functional ? 'accepted' : 'declined';
			document.documentElement.dataset.ajliiTargetingCookies = state.targeting ? 'accepted' : 'declined';
			window.dispatchEvent(new CustomEvent('ajlii:cookieConsent', { detail: Object.assign({}, state) }));
		};

		const save = function (nextState) {
			state = Object.assign({}, defaults, nextState, { necessary: true, updatedAt: new Date().toISOString() });
			try {
				sessionStorage.setItem(storageKey, JSON.stringify(state));
			} catch (error) {}
			syncInputs();
			publish();
			if (banner) banner.hidden = true;
			if (modal) modal.hidden = true;
			widget.hidden = true;
			focusSettingsControl();
		};

		const openBanner = function () {
			syncInputs();
			widget.hidden = false;
			if (banner) banner.hidden = false;
			if (modal) modal.hidden = true;
		};

		const openSettings = function (trigger) {
			if (trigger) lastSettingsTrigger = trigger;
			syncInputs();
			widget.hidden = false;
			if (banner) banner.hidden = Boolean(storedValue());
			if (modal) modal.hidden = false;
			const firstInput = widget.querySelector('[data-cookie-category]');
			if (firstInput) firstInput.focus();
		};

		const closeSettings = function () {
			if (modal) modal.hidden = true;
			if (storedValue() && banner) {
				banner.hidden = true;
				widget.hidden = true;
			}
			focusSettingsControl();
		};

		widget.querySelectorAll('[data-cookie-action]').forEach(function (button) {
			button.addEventListener('click', function () {
				const action = button.getAttribute('data-cookie-action');
				if (action === 'accept') {
					save({ performance: true, functional: true, targeting: true });
					return;
				}
				if (action === 'reject') {
					save({ performance: false, functional: false, targeting: false });
					return;
				}
				const choices = {};
				widget.querySelectorAll('[data-cookie-category]').forEach(function (input) {
					choices[input.getAttribute('data-cookie-category')] = input.checked;
				});
				save(choices);
			});
		});

		settingsButtons.forEach(function (button) {
			button.addEventListener('click', function () {
				openSettings(button);
			});
		});

		widget.querySelectorAll('[data-cookie-settings-close]').forEach(function (button) {
			button.addEventListener('click', closeSettings);
		});

		if (modal) {
			modal.addEventListener('keydown', function (event) {
				if (event.key === 'Escape') {
					event.preventDefault();
					closeSettings();
					return;
				}
				if (event.key !== 'Tab') return;

				const focusable = Array.from(modal.querySelectorAll('a[href], button:not([disabled]), input:not([disabled]), [tabindex]:not([tabindex="-1"])')).filter(function (element) {
					return !element.hidden;
				});
				if (!focusable.length) {
					event.preventDefault();
					return;
				}
				const first = focusable[0];
				const last = focusable[focusable.length - 1];
				if (event.shiftKey && document.activeElement === first) {
					event.preventDefault();
					last.focus();
				} else if (!event.shiftKey && document.activeElement === last) {
					event.preventDefault();
					first.focus();
				}
			});
		}

		window.ajliiCookieConsent = {
			get: function () {
				return Object.assign({}, state);
			},
			open: openSettings,
			save: save
		};

		if (!storedValue()) {
			openBanner();
		} else {
			widget.hidden = true;
			if (banner) banner.hidden = true;
			if (modal) modal.hidden = true;
			syncInputs();
			publish();
		}
	};

	const initWcag = function () {
		const widget = document.querySelector('[data-wcag-widget]');
		if (!widget || widget.dataset.productionReady === 'true') return;
		widget.dataset.productionReady = 'true';

		const toggle = widget.querySelector('.ajlii-wcag-toggle');
		const panel = widget.querySelector('.ajlii-wcag-panel');
		const close = widget.querySelector('[data-wcag-close]');
		const toggleLabel = widget.querySelector('[data-wcag-toggle-label]');
		const fontOutput = widget.querySelector('[data-wcag-font-output]');
		const pageLanguage = widget.querySelector('[data-wcag-page-language]');
		const storageStatus = widget.querySelector('[data-wcag-storage-status]');
		const storageWarning = widget.dataset.storageWarning || '';
		const speechButton = widget.querySelector('[data-wcag-action="readPage"]');
		const speechLabel = widget.querySelector('[data-wcag-speech-label]');
		const speechStatus = widget.querySelector('[data-wcag-speech-status]');
		const speechStartLabel = speechButton ? speechButton.dataset.speechStartLabel : '';
		const speechStopLabel = speechButton ? speechButton.dataset.speechStopLabel : '';
		const storageKey = 'ajliiAccessibility';
		const toggleNames = ['highlightTitles', 'highlightLinks', 'dyslexiaFont', 'letterSpacing', 'lineHeight', 'fontWeight', 'textAlign', 'muteSounds', 'readingGuide', 'pauseAnimations', 'bigCursor'];
		const exclusiveNames = ['darkContrast', 'lightContrast', 'highContrast', 'highSaturation', 'lowSaturation', 'monochrome'];
		const contrastModes = ['darkContrast', 'lightContrast', 'highContrast'];
		const colorModes = ['highSaturation', 'lowSaturation', 'monochrome'];
		const defaultState = {
			fontScale: 100,
			contrastMode: null,
			colorMode: null,
			highlightTitles: false,
			highlightLinks: false,
			dyslexiaFont: false,
			letterSpacing: false,
			lineHeight: false,
			fontWeight: false,
			textAlign: false,
			muteSounds: false,
			readingGuide: false,
			pauseAnimations: false,
			bigCursor: false,
		};
		let guide = document.querySelector('.ajlii-reading-guide');
		const mediaMuteStates = new WeakMap();

		const showStorageWarning = function () {
			if (storageStatus) storageStatus.textContent = storageWarning;
		};

		const readState = function () {
			let storedValue;
			try {
				storedValue = localStorage.getItem(storageKey);
			} catch (error) {
				showStorageWarning();
				return Object.assign({}, defaultState);
			}

			if (!storedValue) return Object.assign({}, defaultState);

			let storedState;
			try {
				storedState = JSON.parse(storedValue);
			} catch (error) {
				showStorageWarning();
				return Object.assign({}, defaultState);
			}
			if (!storedState || typeof storedState !== 'object' || Array.isArray(storedState)) {
				showStorageWarning();
				return Object.assign({}, defaultState);
			}

			const nextState = Object.assign({}, defaultState);
			toggleNames.forEach(function (name) {
				nextState[name] = storedState[name] === true;
			});
			nextState.contrastMode = contrastModes.includes(storedState.contrastMode) ? storedState.contrastMode : null;
			nextState.colorMode = colorModes.includes(storedState.colorMode) ? storedState.colorMode : null;
			const fontScale = Number(storedState.fontScale);
			if (Number.isFinite(fontScale) && storedState.fontScale !== null) {
				nextState.fontScale = Math.min(160, Math.max(80, Math.round(fontScale / 10) * 10));
			}
			return nextState;
		};
		let state = readState();

		const save = function () {
			try {
				localStorage.setItem(storageKey, JSON.stringify(state));
				if (storageStatus) storageStatus.textContent = '';
			} catch (error) {
				showStorageWarning();
			}
		};

		const updateMedia = function () {
			document.querySelectorAll('audio, video').forEach(function (media) {
				if (state.muteSounds) {
					if (!mediaMuteStates.has(media)) mediaMuteStates.set(media, media.muted);
					media.muted = true;
				} else if (mediaMuteStates.has(media)) {
					media.muted = mediaMuteStates.get(media);
					mediaMuteStates.delete(media);
				}
			});
		};

		const updateGuide = function () {
			if (state.readingGuide && !guide) {
				guide = document.createElement('div');
				guide.className = 'ajlii-reading-guide';
				document.body.appendChild(guide);
				guide.style.top = '50vh';
			}
			if (guide) {
				guide.hidden = !state.readingGuide;
			}
		};

		const setSpeechState = function (isSpeaking, message) {
			if (speechButton) speechButton.setAttribute('aria-pressed', String(isSpeaking));
			if (speechLabel) speechLabel.textContent = isSpeaking ? speechStopLabel : speechStartLabel;
			if (speechStatus) speechStatus.textContent = message || '';
		};

		const apply = function () {
			toggleNames.concat(exclusiveNames).forEach(function (name) {
				document.body.classList.remove('ajlii-wcag-' + name);
			});
			toggleNames.forEach(function (name) {
				document.body.classList.toggle('ajlii-wcag-' + name, Boolean(state[name]));
			});
			if (state.contrastMode) document.body.classList.add('ajlii-wcag-' + state.contrastMode);
			if (state.colorMode) document.body.classList.add('ajlii-wcag-' + state.colorMode);
			document.documentElement.style.setProperty('--ajlii-wcag-font-scale', state.fontScale + '%');
			if (fontOutput) fontOutput.textContent = state.fontScale + '%';
			widget.querySelectorAll('[data-wcag-toggle]').forEach(function (button) {
				const name = button.getAttribute('data-wcag-toggle');
				button.classList.toggle('is-active', Boolean(state[name]));
				button.setAttribute('aria-pressed', String(Boolean(state[name])));
			});
			widget.querySelectorAll('[data-wcag-exclusive]').forEach(function (button) {
				const group = button.getAttribute('data-wcag-exclusive');
				const value = button.getAttribute('data-wcag-value');
				const active = state[group] === value;
				button.classList.toggle('is-active', active);
				button.setAttribute('aria-pressed', String(active));
			});
			if (pageLanguage) {
				pageLanguage.textContent = document.documentElement.lang.replace(/_/g, '-') || widget.dataset.languageUnset || '';
			}
			updateMedia();
			updateGuide();
		};

		const speakPage = function () {
			if (!('speechSynthesis' in window) || typeof window.SpeechSynthesisUtterance !== 'function') {
				setSpeechState(false, widget.dataset.speechUnavailable || '');
				return;
			}
			if (window.speechSynthesis.speaking || window.speechSynthesis.pending) {
				window.speechSynthesis.cancel();
				setSpeechState(false, widget.dataset.speechStopped || '');
				return;
			}
			const context = pageContext();
			const text = [context.title, context.abstract, context.text].filter(Boolean).join('. ').slice(0, 5000);
			if (!text) {
				setSpeechState(false, widget.dataset.speechUnavailable || '');
				return;
			}
			const utterance = new window.SpeechSynthesisUtterance(text);
			utterance.lang = (document.documentElement.lang || 'en-GB').replace(/_/g, '-');
			utterance.onstart = function () {
				setSpeechState(true, widget.dataset.speechStarted || '');
			};
			utterance.onend = function () {
				setSpeechState(false, widget.dataset.speechStopped || '');
			};
			utterance.onerror = function (event) {
				setSpeechState(false, event.error === 'canceled' ? widget.dataset.speechStopped : widget.dataset.speechError);
			};
			try {
				window.speechSynthesis.speak(utterance);
			} catch (error) {
				setSpeechState(false, widget.dataset.speechError || '');
			}
		};

		apply();

		const setPanelOpen = function (isOpen) {
			if (!toggle || !panel) return;
			panel.hidden = !isOpen;
			toggle.setAttribute('aria-expanded', String(isOpen));
			if (toggleLabel) {
				toggleLabel.textContent = isOpen ? toggleLabel.dataset.closeLabel : toggleLabel.dataset.openLabel;
			}
		};
		const closePanel = function () {
			setPanelOpen(false);
			if (toggle) toggle.focus();
		};

		if (toggle && panel) {
			toggle.addEventListener('click', function (event) {
				event.stopImmediatePropagation();
				setPanelOpen(panel.hidden);
			}, true);
		}
		if (close && panel && toggle) {
			close.addEventListener('click', function (event) {
				event.stopImmediatePropagation();
				closePanel();
			}, true);
		}
		if (panel) {
			widget.addEventListener('keydown', function (event) {
				if (event.key === 'Escape' && !panel.hidden) {
					event.preventDefault();
					closePanel();
				}
			});
		}
		widget.querySelectorAll('[data-wcag-toggle]').forEach(function (button) {
			button.addEventListener('click', function (event) {
				event.stopImmediatePropagation();
				const name = button.getAttribute('data-wcag-toggle');
				state[name] = !state[name];
				save();
				apply();
			}, true);
		});
		widget.querySelectorAll('[data-wcag-exclusive]').forEach(function (button) {
			button.addEventListener('click', function (event) {
				event.stopImmediatePropagation();
				const group = button.getAttribute('data-wcag-exclusive');
				const value = button.getAttribute('data-wcag-value');
				state[group] = state[group] === value ? null : value;
				save();
				apply();
			}, true);
		});
		widget.querySelectorAll('[data-wcag-action]').forEach(function (button) {
			button.addEventListener('click', function (event) {
				event.stopImmediatePropagation();
				const action = button.getAttribute('data-wcag-action');
				if (action === 'fontUp') state.fontScale = Math.min(160, state.fontScale + 10);
				if (action === 'fontDown') state.fontScale = Math.max(80, state.fontScale - 10);
				if (action === 'profiles') {
					state.dyslexiaFont = true;
					state.lineHeight = true;
					state.highlightLinks = true;
				}
				if (action === 'readPage') {
					speakPage();
					return;
				}
				if (action === 'reset') {
					if ('speechSynthesis' in window) window.speechSynthesis.cancel();
					state = Object.assign({}, defaultState);
					setSpeechState(false, '');
				}
				save();
				apply();
			}, true);
		});
		document.addEventListener('pointermove', function (event) {
			if (guide && state.readingGuide) {
				guide.style.top = event.clientY + 'px';
			}
		});
		document.addEventListener('focusin', function (event) {
			if (!guide || !state.readingGuide || !event.target.getBoundingClientRect) return;
			const bounds = event.target.getBoundingClientRect();
			guide.style.top = bounds.top + bounds.height / 2 + 'px';
		});
	};

	const initAi = function () {
		const panel = document.querySelector('[data-ajlii-ai-panel]');
		if (!panel) return;
		const answer = panel.querySelector('[data-ai-answer]');
		const status = panel.querySelector('[data-ai-status]');
		const question = panel.querySelector('[data-ai-question]');
		const close = panel.querySelector('[data-ajlii-ai-close]');
		const proxy = panel.getAttribute('data-ai-proxy-url');
		const provider = panel.getAttribute('data-ai-provider') || 'openai';
		const model = panel.getAttribute('data-ai-model') || '';

		const open = function () {
			panel.hidden = false;
			document.body.classList.add('ajlii-modal-open');
			if (question) question.focus();
		};
		const hide = function () {
			panel.hidden = true;
			document.body.classList.remove('ajlii-modal-open');
		};
		const localAnswer = function (action) {
			const context = pageContext();
			const body = context.text || 'No readable page text was detected.';
			if (action === 'keyPoints') return body.replace(/([.!?])\s+/g, '$1|').split('|').slice(0, 5).join('\n\n');
			if (action === 'methods') return /method|survey|interview|case study|sample|data|analysis/i.test(body) ? 'Method or evidence language is visible on this page. Review the highlighted sections in the article text for the full context.' : 'No clear method section was detected in the visible page text.';
			if (action === 'references') return context.isArticle ? 'Use the article references, DOI, keywords, and abstract as your reading path. The Smart Discovery panel can extract visible citation and metadata signals.' : 'This is a journal information page. Use the main navigation, search, and footer links for the relevant AJLII reading path.';
			return (context.abstract || body).slice(0, 900);
		};
		const run = async function (action) {
			const context = pageContext();
			if (status) status.textContent = proxy ? 'Reading page context...' : 'AI proxy is not configured; showing local reading aid.';
			if (answer) answer.textContent = '';
			if (!proxy) {
				if (answer) answer.textContent = localAnswer(action);
				return;
			}
			try {
				const response = await fetch(proxy, {
					method: 'POST',
					headers: { 'Content-Type': 'application/json' },
					credentials: 'same-origin',
					body: JSON.stringify({ provider: provider, model: model, action: action, question: question ? question.value : '', article: context })
				});
				if (!response.ok) throw new Error('The AI service returned HTTP ' + response.status);
				const data = await response.json();
				if (answer) answer.textContent = data.answer || data.text || data.output || 'No answer returned.';
				if (status) status.textContent = 'Done';
			} catch (error) {
				if (status) status.textContent = error.message + ' Showing local reading aid instead.';
				if (answer) answer.textContent = localAnswer(action);
			}
		};

		document.querySelectorAll('[data-ajlii-ai-open], .ajlii-ai-discovery').forEach(function (button) {
			if (button.dataset.productionAi === 'true') return;
			button.dataset.productionAi = 'true';
			button.addEventListener('click', function (event) {
				event.preventDefault();
				open();
			}, true);
		});
		panel.querySelectorAll('[data-ai-action]').forEach(function (button) {
			button.addEventListener('click', function (event) {
				event.stopImmediatePropagation();
				run(button.getAttribute('data-ai-action'));
			}, true);
		});
		if (close) close.addEventListener('click', hide);
		panel.addEventListener('click', function (event) {
			if (event.target === panel) hide();
		});
	};

	const initHomepageSlider = function () {
		document.querySelectorAll('[data-ajlii-home-slider]').forEach(function (slider) {
			if (slider.dataset.productionSlider === 'true') return;
			slider.dataset.productionSlider = 'true';

			const slides = Array.from(slider.querySelectorAll('[data-slider-slide]'));
			const prev = slider.querySelector('[data-slider-prev]');
			const next = slider.querySelector('[data-slider-next]');
			const dots = slider.querySelector('[data-slider-dots]');
			const autoplay = slider.getAttribute('data-autoplay') === 'true' && !window.matchMedia('(prefers-reduced-motion: reduce)').matches;
			let index = Math.max(0, slides.findIndex(function (slide) {
				return slide.classList.contains('is-active');
			}));
			let timer = null;

			if (!slides.length) return;

			const show = function (nextIndex) {
				index = (nextIndex + slides.length) % slides.length;
				slides.forEach(function (slide, slideIndex) {
					const active = slideIndex === index;
					slide.classList.toggle('is-active', active);
					slide.setAttribute('aria-hidden', String(!active));
				});
				if (dots) {
					Array.from(dots.querySelectorAll('button')).forEach(function (dot, dotIndex) {
						const active = dotIndex === index;
						dot.classList.toggle('is-active', active);
						dot.setAttribute('aria-current', active ? 'true' : 'false');
					});
				}
			};

			const stop = function () {
				if (timer) {
					window.clearInterval(timer);
					timer = null;
				}
			};

			const start = function () {
				stop();
				if (autoplay && slides.length > 1) {
					timer = window.setInterval(function () {
						show(index + 1);
					}, 6500);
				}
			};

			if (dots) {
				dots.innerHTML = '';
				slides.forEach(function (slide, slideIndex) {
					const dot = document.createElement('button');
					dot.type = 'button';
					dot.setAttribute('aria-label', 'Show slide ' + (slideIndex + 1));
					dot.addEventListener('click', function () {
						show(slideIndex);
						start();
					});
					dots.appendChild(dot);
				});
			}
			if (prev) {
				prev.addEventListener('click', function () {
					show(index - 1);
					start();
				});
			}
			if (next) {
				next.addEventListener('click', function () {
					show(index + 1);
					start();
				});
			}

			slider.addEventListener('mouseenter', stop);
			slider.addEventListener('mouseleave', start);
			slider.addEventListener('focusin', stop);
			slider.addEventListener('focusout', start);
			show(index);
			start();
		});
	};

	ready(function () {
		initHomepageSlider();
		initLoginGuidelines();
		initCountryMap();
		initLoginModal();
		initHeaderSearch();
		initCookieConsent();
		initCitationMonitor();
		initSearchExports();
		initAltmetric();
		initWcag();
		initAi();
	});
})();
