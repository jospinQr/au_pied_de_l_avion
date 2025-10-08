/**
 * Composant Table - Tableau de données réutilisable
 * Avec tri, recherche et pagination côté client
 */

/**
 * Créer un tableau de données interactif
 * @param {Object} config - Configuration du tableau
 * @returns {Object} Instance du tableau avec méthodes
 */
export function createTable(config = {}) {
    const {
        container,
        columns = [],
        data = [],
        searchable = true,
        sortable = true,
        pagination = true,
        itemsPerPage = 10,
        emptyMessage = 'Aucune donnée disponible',
        onRowClick = null,
        rowActions = null
    } = config;

    let currentData = [...data];
    let currentPage = 1;
    let sortColumn = null;
    let sortDirection = 'asc';
    let searchTerm = '';

    // État du tableau
    const state = {
        data: currentData,
        filteredData: currentData,
        page: currentPage,
        totalPages: Math.ceil(currentData.length / itemsPerPage)
    };

    /**
     * Rendre le tableau
     */
    function render() {
        if (!container) return;

        // Appliquer la recherche
        let filteredData = currentData;
        if (searchTerm) {
            filteredData = currentData.filter(item => {
                return columns.some(col => {
                    const value = getNestedValue(item, col.field);
                    return String(value).toLowerCase().includes(searchTerm.toLowerCase());
                });
            });
        }

        // Appliquer le tri
        if (sortColumn) {
            filteredData = [...filteredData].sort((a, b) => {
                const aVal = getNestedValue(a, sortColumn);
                const bVal = getNestedValue(b, sortColumn);
                
                if (aVal === bVal) return 0;
                
                const comparison = aVal > bVal ? 1 : -1;
                return sortDirection === 'asc' ? comparison : -comparison;
            });
        }

        state.filteredData = filteredData;
        state.totalPages = Math.ceil(filteredData.length / itemsPerPage);

        // Pagination
        const startIndex = (currentPage - 1) * itemsPerPage;
        const endIndex = startIndex + itemsPerPage;
        const paginatedData = filteredData.slice(startIndex, endIndex);

        // HTML du tableau
        let html = '';

        // Barre de recherche
        if (searchable) {
            html += `
                <div class="search-filter-bar mb-3">
                    <div class="row">
                        <div class="col-md-6">
                            <input type="search" class="form-control" id="table-search" 
                                   placeholder="Rechercher..." aria-label="Rechercher dans le tableau"
                                   value="${escapeHtml(searchTerm)}">
                        </div>
                        <div class="col-md-6 text-end">
                            <span class="text-muted">
                                ${filteredData.length} résultat(s)
                            </span>
                        </div>
                    </div>
                </div>
            `;
        }

        // Tableau
        html += `
            <div class="table-responsive">
                <table class="table table-hover table-striped align-middle">
                    <thead>
                        <tr>
                            ${columns.map(col => `
                                <th scope="col" ${sortable && col.sortable !== false ? `class="cursor-pointer" data-sort="${col.field}"` : ''}>
                                    ${escapeHtml(col.label)}
                                    ${sortable && col.sortable !== false ? `
                                        <i class="bi bi-arrow-down-up ms-1 ${sortColumn === col.field ? (sortDirection === 'asc' ? 'bi-arrow-up' : 'bi-arrow-down') : ''}"></i>
                                    ` : ''}
                                </th>
                            `).join('')}
                            ${rowActions ? '<th scope="col" class="text-end">Actions</th>' : ''}
                        </tr>
                    </thead>
                    <tbody>
                        ${paginatedData.length === 0 ? `
                            <tr>
                                <td colspan="${columns.length + (rowActions ? 1 : 0)}" class="text-center py-5">
                                    <div class="empty-state">
                                        <div class="empty-state-icon">
                                            <i class="bi bi-inbox"></i>
                                        </div>
                                        <p class="empty-state-text">${escapeHtml(emptyMessage)}</p>
                                    </div>
                                </td>
                            </tr>
                        ` : paginatedData.map((item, index) => `
                            <tr ${onRowClick ? 'class="cursor-pointer" data-row-index="' + index + '"' : ''}>
                                ${columns.map(col => `
                                    <td>${formatCell(item, col)}</td>
                                `).join('')}
                                ${rowActions ? `
                                    <td class="table-actions text-end">
                                        ${rowActions(item)}
                                    </td>
                                ` : ''}
                            </tr>
                        `).join('')}
                    </tbody>
                </table>
            </div>
        `;

        // Pagination
        if (pagination && state.totalPages > 1) {
            html += renderPagination();
        }

        container.innerHTML = html;

        // Attacher les événements
        attachEvents();
    }

    /**
     * Rendre la pagination
     */
    function renderPagination() {
        const maxButtons = 5;
        const startPage = Math.max(1, currentPage - Math.floor(maxButtons / 2));
        const endPage = Math.min(state.totalPages, startPage + maxButtons - 1);

        let html = `
            <nav aria-label="Navigation de pagination">
                <ul class="pagination justify-content-center">
                    <li class="page-item ${currentPage === 1 ? 'disabled' : ''}">
                        <a class="page-link" href="#" data-page="prev" aria-label="Précédent">
                            <span aria-hidden="true">&laquo;</span>
                        </a>
                    </li>
        `;

        for (let i = startPage; i <= endPage; i++) {
            html += `
                <li class="page-item ${i === currentPage ? 'active' : ''}">
                    <a class="page-link" href="#" data-page="${i}">${i}</a>
                </li>
            `;
        }

        html += `
                    <li class="page-item ${currentPage === state.totalPages ? 'disabled' : ''}">
                        <a class="page-link" href="#" data-page="next" aria-label="Suivant">
                            <span aria-hidden="true">&raquo;</span>
                        </a>
                    </li>
                </ul>
            </nav>
        `;

        return html;
    }

    /**
     * Attacher les événements
     */
    function attachEvents() {
        // Recherche
        const searchInput = container.querySelector('#table-search');
        if (searchInput) {
            searchInput.addEventListener('input', (e) => {
                searchTerm = e.target.value;
                currentPage = 1;
                render();
            });
        }

        // Tri
        if (sortable) {
            container.querySelectorAll('[data-sort]').forEach(th => {
                th.addEventListener('click', () => {
                    const field = th.dataset.sort;
                    if (sortColumn === field) {
                        sortDirection = sortDirection === 'asc' ? 'desc' : 'asc';
                    } else {
                        sortColumn = field;
                        sortDirection = 'asc';
                    }
                    render();
                });
            });
        }

        // Pagination
        if (pagination) {
            container.querySelectorAll('[data-page]').forEach(link => {
                link.addEventListener('click', (e) => {
                    e.preventDefault();
                    const page = link.dataset.page;
                    
                    if (page === 'prev') {
                        currentPage = Math.max(1, currentPage - 1);
                    } else if (page === 'next') {
                        currentPage = Math.min(state.totalPages, currentPage + 1);
                    } else {
                        currentPage = parseInt(page);
                    }
                    
                    render();
                });
            });
        }

        // Clic sur une ligne
        if (onRowClick) {
            container.querySelectorAll('[data-row-index]').forEach(row => {
                row.addEventListener('click', (e) => {
                    // Ne pas déclencher si on clique sur un bouton d'action
                    if (e.target.closest('.table-actions')) return;
                    
                    const index = parseInt(row.dataset.rowIndex);
                    const startIndex = (currentPage - 1) * itemsPerPage;
                    const item = state.filteredData[startIndex + index];
                    onRowClick(item);
                });
            });
        }
    }

    /**
     * Formater une cellule
     */
    function formatCell(item, column) {
        const value = getNestedValue(item, column.field);
        
        if (column.render) {
            return column.render(value, item);
        }
        
        return escapeHtml(value);
    }

    /**
     * Obtenir une valeur imbriquée d'un objet
     */
    function getNestedValue(obj, path) {
        return path.split('.').reduce((acc, part) => acc && acc[part], obj);
    }

    /**
     * Échapper les caractères HTML
     */
    function escapeHtml(text) {
        if (text === null || text === undefined) return '';
        const map = {
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        };
        return String(text).replace(/[&<>"']/g, m => map[m]);
    }

    // API publique
    const tableAPI = {
        render,
        setData: (newData) => {
            currentData = [...newData];
            currentPage = 1;
            render();
        },
        refresh: render,
        getData: () => state.filteredData,
        getState: () => ({ ...state })
    };

    // Rendu initial
    render();

    return tableAPI;
}

export default createTable;
