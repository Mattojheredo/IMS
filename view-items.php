<?php
include 'includes/db.php';
include 'includes/categories.php';   // shared category list
include_once 'includes/products.php'; // product catalog: shelf life and pictures

// Names and categories of the known products (for the Name suggestions and the auto category)
$catalogNames = array_keys(product_catalog());
$catalogCategories = [];

foreach (product_catalog() as $pname => $info) {
    $key = strtolower(trim(preg_replace('/\s+/', ' ', $pname)));
    $catalogCategories[$key] = $info[0];
}

// Error message sent back by save-item.php / update-item.php / delete-item.php
$error = trim($_GET['error'] ?? '');

// ---------- Search by name + category filter ----------
$search = trim($_GET['q'] ?? '');
$filterCat = trim($_GET['category'] ?? '');
$lowOnly = isset($_GET['low']);   // ?low=1 shows only low-stock items

$where = [];
$params = [];
if ($search !== '') {
    $where[] = 'name LIKE ?';
    $params[] = '%' . $search . '%';
}
if ($filterCat !== '') {
    $where[] = 'category = ?';
    $params[] = $filterCat;
}

if ($lowOnly) {
    $where[] = 'quantity <= restock_level';
}

$sql = 'SELECT * FROM items';
if ($where) {
    $sql .= ' WHERE ' . implode(' AND ', $where);
}
$sql .= ' ORDER BY date_added DESC, id DESC';

$stmt = $db->prepare($sql);
$stmt->execute($params);
$items = $stmt->fetchAll(PDO::FETCH_ASSOC);

$totalItems = (int)$db->query('SELECT COUNT(*) FROM items')->fetchColumn();

$categories = $db->query(
    "SELECT DISTINCT category FROM items WHERE category IS NOT NULL AND category <> '' ORDER BY category"
)->fetchAll(PDO::FETCH_COLUMN);

// Filter list = shared categories + any older category already saved in the database
$filterOptions = array_values(array_unique(array_merge($categoryList, $categories)));

// Where the save/update/delete scripts send you back to (keeps your search and filter)
$returnQuery = http_build_query(array_filter(['q' => $search, 'category' => $filterCat, 'low' => $lowOnly ? '1' : '']));

// How many items are low, and the link that turns the low-stock filter on or off
$lowCount = (int)$db->query('SELECT COUNT(*) FROM items WHERE quantity <= restock_level')->fetchColumn();
$lowToggle = 'view-items.php' . (($q = http_build_query(array_filter(['q' => $search, 'category' => $filterCat, 'low' => $lowOnly ? '' : '1']))) ? '?' . $q : '');
$returnTo = 'view-items.php' . ($returnQuery ? '?' . $returnQuery : '');

$pageTitle = 'Items';
$pageCss   = ['CSS/table.css'];
include 'includes/header.php';
?>
<div class="items-page">
  <header>Items</header>


  <?php if ($error): ?>
    <p class="error"><?= htmlspecialchars($error) ?></p>
  <?php endif; ?>

  <!-- Toolbar: add, search, category filter, clear -->
  <form class="toolbar" method="get" action="view-items.php">
    <?php if ($lowOnly): ?><input type="hidden" name="low" value="1"><?php endif; ?>
    <button type="button" class="btn btn-add" id="open-add">+ Add Item</button>
    <input type="text" name="q" placeholder="Search by name" value="<?= htmlspecialchars($search) ?>">
    <select name="category" onchange="this.form.submit()">
      <option value="">All Categories</option>
      <?php foreach ($filterOptions as $cat): ?>
        <option value="<?= htmlspecialchars($cat) ?>" <?= $cat === $filterCat ? 'selected' : '' ?>>
          <?= htmlspecialchars($cat) ?>
        </option>
      <?php endforeach; ?>
    </select>
    <a href="<?= htmlspecialchars($lowToggle) ?>" class="btn btn-low<?= $lowOnly ? ' on' : '' ?>">Low stock (<?= $lowCount ?>)</a>
    <button type="button" class="btn btn-clear" id="clear-filters">
    Clear
</button>
  </form>

  <div class="table-wrap">
    <table>
      <thead>
        <tr>
          <th>Name</th>
          <th>Category</th>
          <th>Quantity</th>
          <th>Price</th>
          <th>Date Added</th>
          <th>Restock Level</th>
          <th>Expiration</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($items as $item):
            $qty     = (int)$item['quantity'];
            $status  = $qty <= 0 ? 'Out of stock' : ($qty <= (int)$item['restock_level'] ? 'Low stock' : 'In stock');
            $image   = product_image($item['name']);
            $file    = 'Images/products/' . product_slug($item['name']) . '.jpg';

            // Expiration text and colour (the date itself is set automatically when the item is added)
            $exp = $item['expiration_date'] ?? '';
            $expText = 'No expiration';
            $expCls  = 'exp-none';
            if ($exp !== '' && ($ts = strtotime($exp))) {
                $days    = (int)floor(($ts - strtotime('today')) / 86400);
                $expCls  = $days < 0 ? 'exp-expired' : ($days <= 7 ? 'exp-soon' : '');
                $expText = date('M j, Y', $ts) . ($days < 0 ? ' (expired)' : '');
            }
        ?>
          <tr class="clickable" tabindex="0" title="Click to see the details"
            data-id="<?= (int)$item['id'] ?>"
              data-name="<?= htmlspecialchars($item['name']) ?>"
              data-category="<?= htmlspecialchars($item['category'] ?? '') ?>"
              data-quantity="<?= $qty ?>"
              data-price="₱<?= number_format((float)$item['price'], 2) ?>"
              data-restock="<?= (int)$item['restock_level'] ?>"
              data-added="<?= htmlspecialchars(date('M j, Y', strtotime($item['date_added']))) ?>"
              data-expiry="<?= htmlspecialchars($expText) ?>"
              data-expiration-date="<?= htmlspecialchars($exp) ?>"
              data-expiry-class="<?= $expCls ?>"
              data-status="<?= $status ?>"
              data-image="<?= htmlspecialchars($image) ?>"
              data-file="<?= htmlspecialchars($file) ?>">
            <td><?= htmlspecialchars($item['name']) ?></td>
            <td><?= htmlspecialchars($item['category'] ?? '') ?></td>
            <td>
                <?= (int)$item['quantity'] ?>
                <?php if ((int)$item['quantity'] <= 0): ?>
                <span class="badge badge-out">Out</span>
                <?php elseif ((int)$item['quantity'] <= (int)$item['restock_level']): ?>
                <span class="badge badge-low">Low</span>
                <?php endif; ?>
            </td>
            <td>₱<?= number_format((float)$item['price'], 2) ?></td>
            <td><?= htmlspecialchars(date('M j, Y', strtotime($item['date_added']))) ?></td>
            <td><?= (int)$item['restock_level'] ?></td>
            <td><span class="<?= $expCls ?>"><?= htmlspecialchars($exp !== '' ? $expText : '—') ?></span></td>
            <td class="actions">
            <button type="button" class="btn btn-edit"
                data-id="<?= (int)$item['id'] ?>"
                data-name="<?= htmlspecialchars($item['name']) ?>"
                data-category="<?= htmlspecialchars($item['category'] ?? '') ?>"
                data-quantity="<?= (int)$item['quantity'] ?>"
                data-price="<?= htmlspecialchars($item['price']) ?>"
                data-restock="<?= (int)$item['restock_level'] ?>">Edit</button>

              <!-- Delete goes to delete-item.php with this row's id -->
              <form method="post" action="delete-item.php" class="inline-form">
                  <input type="hidden" name="id" value="<?= (int)$item['id'] ?>">
                  <input type="hidden" name="return_to" value="<?= htmlspecialchars($returnTo) ?>">

              <button type="submit" class="btn btn-del">Delete</button>
      </form>
            </td>
          </tr>
        <?php endforeach; ?>

        <?php if (!$items): ?>
          <tr>
            <td colspan="8" class="empty">
              <?= $lowOnly ? 'Nothing is low on stock right now.' : (($search !== '' || $filterCat !== '') ? 'No items match your search.' : 'No items yet. Click + Add Item to create one.') ?>
            </td>
          </tr>
        <?php endif; ?>
      </tbody>
    </table>
  </div>

  <p class="count">Showing <?= count($items) ?> of <?= $totalItems ?> items</p>

<!-- Add / Edit dialog.
    Add  -> save-item.php
    Edit -> update-item.php (sends the item's id, so it edits instead of duplicating) -->

<dialog id="item-dialog">
<form method="post" id="item-form" action="save-item.php">
    <h2 id="dialog-title">Add Item</h2>
    <input type="hidden" name="id" id="f-id" value="">
    <input type="hidden" name="return_to" value="<?= htmlspecialchars($returnTo) ?>">

    <label>Name
    <div class="name-field">
        <input
            type="text"
            name="name"
            id="f-name"
            autocomplete="off"
            placeholder="Enter or search for an item"
            required
        >

        <div id="product-suggestions" class="product-suggestions"></div>
    </div>
</label>
    <label>Category
      <select name="category" id="f-category">
        <option value="">Select a category</option>
        <?php foreach ($categoryList as $c): ?>
          <option value="<?= htmlspecialchars($c) ?>"><?= htmlspecialchars($c) ?></option>
        <?php endforeach; ?>
      </select>
    </label>
    <div class="row">
      <label>Quantity
        <input type="number" name="quantity" id="f-quantity" min="0" step="1" required>
      </label>
      <label>Price (₱)
        <input type="number" name="price" id="f-price" min="0" step="0.01" required>
        </label>
        <label>Restock Level
        <input type="number" name="restock_level" id="f-restock" min="0" step="1">
        </label>
    </div>
    

    <div class="dialog-actions">
        <button type="button" class="btn btn-cancel" id="dialog-cancel">Cancel</button>
        <button type="submit" class="btn btn-edit">Save</button>
    </div>
    </form>
</dialog>

<!-- Details window -->
<dialog id="detail-dialog">
    <div class="detail">

        <div class="detail-photo">
            <img id="d-img" alt="" hidden>
        </div>

        <div class="detail-info">
            <h2 id="d-name"></h2>
            <p class="detail-cat" id="d-cat"></p>
            <span class="detail-status" id="d-status"></span>

            <dl>
                <dt>Quantity</dt>
                <dd id="d-qty"></dd>

                <dt>Price</dt>
                <dd id="d-price"></dd>

                <dt>Restock level</dt>
                <dd id="d-restock"></dd>

                <dt>Date added</dt>
                <dd id="d-added"></dd>

                <dt>Expiration</dt>
                <dd id="d-exp"></dd>
            </dl>

            <!-- Only visible when the item has no image -->
            <div id="no-image-tools" hidden>
                <hr>

                <form method="post" action="upload-product-image.php"
                      enctype="multipart/form-data">
                    <input type="hidden" name="id" id="d-image-id">

                    <label>
                        Add Product Image
                        <input type="file" name="product_image"
                               accept=".jpg,.jpeg,.png,.webp" required>
                    </label>

                    <button type="submit" class="btn btn-edit">
                        Upload Image
                    </button>
                </form>

                <hr>

                <form method="post" action="update-expiration.php">
                    <input type="hidden" name="id" id="d-exp-id">

                    <label>
                        Customize Expiration Date
                        <input type="date" name="expiration_date"
                               id="d-exp-date" required>
                    </label>

                    <button type="submit" class="btn btn-edit">
                        Save Expiration
                    </button>
                </form>
            </div>

            <div class="dialog-actions">
                <button type="button" class="btn btn-cancel"
                        id="detail-close">Close</button>
            </div>
        </div>

    </div>
</dialog>



<!-- Delete confirmation popup -->
<dialog id="delete-dialog" class="delete-dialog">
    <div class="delete-content">
        <div class="delete-icon">!</div>

        <h2>Delete Item?</h2>

        <p>
            Are you sure you want to delete
            <strong id="delete-item-name"></strong>?
        </p>

        <p class="delete-warning">
            This action cannot be undone.
        </p>

        <div class="delete-actions">
            <button type="button" id="cancel-delete">
                Cancel
            </button>

            <button type="button" id="confirm-delete">
                Delete Item
            </button>
        </div>
    </div>
</dialog>


<script>
(function () {
    const dialog = document.getElementById('item-dialog');
    const form = document.getElementById('item-form');
    const field = id => document.getElementById(id);

    const CATALOG = <?= json_encode($catalogCategories, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE) ?>;
    const PRODUCT_NAMES = <?= json_encode($catalogNames, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_UNESCAPED_UNICODE) ?>;

    let dialogMode = 'add';

    // ADD AND EDIT ITEM DIALOG
    function openDialog(mode, data) {
        dialogMode = mode;

        field('dialog-title').textContent =
            mode === 'add' ? 'Add Item' : 'Edit Item';

        form.action = mode === 'add'
            ? 'save-item.php'
            : 'update-item.php';

        field('f-id').value = data.id || '';
        field('f-name').value = data.name || '';

        const sel = field('f-category');
        const cat = data.category || '';

        if (cat && ![...sel.options].some(o => o.value === cat)) {
            sel.add(new Option(cat, cat));
        }

        sel.value = cat;

        field('f-quantity').value = data.quantity ?? 0;
        field('f-price').value = data.price ?? 0;
        field('f-restock').value = data.restock ?? 5;

        dialog.showModal();
        field('f-name').focus();
    }

    // CUSTOM PRODUCT SUGGESTIONS
const nameInput = field('f-name');
const suggestionsBox = field('product-suggestions');

let selectedSuggestion = -1;

function normalizeName(value) {
    return value.trim().toLowerCase().replace(/\s+/g, ' ');
}

function updateCategory(name) {
    if (dialogMode !== 'add') return;

    const key = normalizeName(name);

    if (CATALOG[key]) {
        field('f-category').value = CATALOG[key];
    }
}

function hideSuggestions() {
    suggestionsBox.innerHTML = '';
    suggestionsBox.classList.remove('show');
    selectedSuggestion = -1;
}

function showSuggestions() {
    const search = normalizeName(nameInput.value);

    const matches = PRODUCT_NAMES
        .filter(name => normalizeName(name).includes(search))
        .slice(0, 8);

    suggestionsBox.innerHTML = '';
    selectedSuggestion = -1;

    if (!matches.length) {
        hideSuggestions();
        return;
    }

    matches.forEach(name => {
        const option = document.createElement('button');

        option.type = 'button';
        option.className = 'product-suggestion';
        option.textContent = name;

        option.addEventListener('mousedown', e => e.preventDefault());

        option.addEventListener('click', () => {
            nameInput.value = name;
            updateCategory(name);
            hideSuggestions();
        });

        suggestionsBox.appendChild(option);
    });

    suggestionsBox.classList.add('show');
}

nameInput.addEventListener('input', () => {
    updateCategory(nameInput.value);
    showSuggestions();
});

nameInput.addEventListener('focus', showSuggestions);

nameInput.addEventListener('keydown', e => {
    const options = suggestionsBox.querySelectorAll('.product-suggestion');

    if (!suggestionsBox.classList.contains('show') || !options.length) {
        return;
    }

    if (e.key === 'ArrowDown') {
        e.preventDefault();
        selectedSuggestion = (selectedSuggestion + 1) % options.length;
    } else if (e.key === 'ArrowUp') {
        e.preventDefault();
        selectedSuggestion =
            (selectedSuggestion - 1 + options.length) % options.length;
    } else if (e.key === 'Enter' && selectedSuggestion >= 0) {
        e.preventDefault();
        options[selectedSuggestion].click();
        return;
    } else if (e.key === 'Escape') {
        hideSuggestions();
        return;
    } else {
        return;
    }

    options.forEach((option, index) => {
        option.classList.toggle('active', index === selectedSuggestion);
    });

    options[selectedSuggestion].scrollIntoView({ block: 'nearest' });
});

document.addEventListener('click', e => {
    if (!e.target.closest('.name-field')) {
        hideSuggestions();
    }
});

    // ITEM DETAILS DIALOG
    const detail = field('detail-dialog');

    function showDetail(tr) {
        const d = tr.dataset;

        field('d-name').textContent = d.name;
        field('d-cat').textContent = d.category || 'No category';
        field('d-qty').textContent = d.quantity;
        field('d-price').textContent = d.price;
        field('d-restock').textContent = d.restock;
        field('d-added').textContent = d.added;
        field('d-exp').textContent = d.expiry;

        const tools = field('no-image-tools');
        tools.hidden = !!d.image;

        field('d-image-id').value = d.id;
        field('d-exp-id').value = d.id;
        field('d-exp-date').value = d.expirationDate || '';

        field('d-exp').className = d.expiryClass;
        field('d-status').textContent = d.status;

        field('d-status').className =
            'detail-status ' +
            (d.status === 'In stock'
                ? 'ok'
                : d.status === 'Low stock'
                    ? 'low'
                    : 'out');

        const img = field('d-img');
        const photo = img.closest('.detail-photo');

        img.hidden = true;
        img.removeAttribute('src');
        img.alt = '';

        if (d.image) {
            photo.hidden = false;

            img.onload = () => {
                img.hidden = false;
            };

            img.onerror = () => {
                photo.hidden = true;
            };

            img.alt = d.name;
            img.src = d.image;
        } else {
            photo.hidden = true;
        }

        detail.showModal();
    }

    document.querySelectorAll('tr.clickable').forEach(tr => {
        tr.addEventListener('click', e => {
            if (!e.target.closest('button, form, a')) {
                showDetail(tr);
            }
        });

        tr.addEventListener('keydown', e => {
            if (e.key === 'Enter' && e.target === tr) {
                showDetail(tr);
            }
        });
    });

    field('detail-close').addEventListener('click', () => {
        detail.close();
    });

    detail.addEventListener('click', e => {
        if (e.target === detail) detail.close();
    });

    // OPEN ADD ITEM
    document.getElementById('open-add').addEventListener('click', () => {
        openDialog('add', {});
    });

    // OPEN EDIT ITEM
    document.querySelectorAll('.btn-edit[data-id]').forEach(btn => {
        btn.addEventListener('click', () => {
            openDialog('edit', btn.dataset);
        });
    });

    // OPEN ADD DIALOG FROM URL
    if (new URLSearchParams(location.search).has('add')) {
        openDialog('add', {});
    }

    // CLOSE ADD/EDIT DIALOG
    document.getElementById('dialog-cancel').addEventListener('click', () => {
        dialog.close();
    });

    dialog.addEventListener('click', e => {
        if (e.target === dialog) dialog.close();
    });

    // CLEAR FILTERS
    document.getElementById('clear-filters').addEventListener('click', () => {
        window.location.replace('view-items.php');
    });

    // CUSTOM DELETE CONFIRMATION
    let pendingDeleteForm = null;

    const deleteDialog = field('delete-dialog');

    document.querySelectorAll('.inline-form').forEach(deleteForm => {
        deleteForm.addEventListener('submit', function (e) {
            e.preventDefault();

            pendingDeleteForm = this;

            const row = this.closest('tr');
            const itemName = row?.dataset.name || 'this item';

            field('delete-item-name').textContent = itemName;

            deleteDialog.showModal();
        });
    });

    // CANCEL DELETE
    field('cancel-delete').addEventListener('click', () => {
        pendingDeleteForm = null;
        deleteDialog.close();
    });

    // CONFIRM DELETE
    field('confirm-delete').addEventListener('click', () => {
        if (!pendingDeleteForm) return;

        const formToDelete = pendingDeleteForm;
        pendingDeleteForm = null;

        deleteDialog.close();

        HTMLFormElement.prototype.submit.call(formToDelete);
    });

    // CLOSE WHEN CLICKING OUTSIDE
    deleteDialog.addEventListener('click', e => {
        if (e.target === deleteDialog) {
            pendingDeleteForm = null;
            deleteDialog.close();
        }
    });

})();
</script>


</div>
<?php include 'includes/footer.php'; ?>