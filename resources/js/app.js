import { createIcons, Amphora, Apple, ArrowRight, CheckCircle2, ChevronDown, CircleCheck, CircleCheckBig, CircleUserRound, ClipboardList, Clock, Droplets, ExternalLink, Eye, EyeOff, FolderPlus, FolderTree, GripVertical, HandHeart, Headset, HeartHandshake, Image, IndianRupee, LayoutDashboard, Leaf, Lock, LogOut, Mail, MapPin, Menu, MessageCircle, MessagesSquare, Package, PawPrint, Pencil, Phone, Plus, Ruler, Save, Search, ShieldCheck, ShoppingBag, ShoppingCart, Shovel, Sprout, Star, Store, Sun, Trash2, Trees, TriangleAlert, Truck, UserRound } from 'lucide';
const icons = { Amphora, Apple, ArrowRight, CheckCircle2, ChevronDown, CircleCheck, CircleCheckBig, CircleUserRound, ClipboardList, Clock, Droplets, ExternalLink, Eye, EyeOff, FolderPlus, FolderTree, GripVertical, HandHeart, Headset, HeartHandshake, Image, IndianRupee, LayoutDashboard, Leaf, Lock, LogOut, Mail, MapPin, Menu, MessageCircle, MessagesSquare, Package, PawPrint, Pencil, Phone, Plus, Ruler, Save, Search, ShieldCheck, ShoppingBag, ShoppingCart, Shovel, Sprout, Star, Store, Sun, Trash2, Trees, TriangleAlert, Truck, UserRound };

createIcons({
    icons,
});


document.addEventListener('DOMContentLoaded', () => {

    document.querySelectorAll('[data-error-field]').forEach((message) => {
        const [base, ...parts] = message.dataset.errorField.split('.');
        const name = base + parts.map(part => '[' + part + ']').join('');
        const fields = document.getElementsByName(base === 'images' && parts.length ? 'images[]' : name);
        const field = fields.length === 1 ? fields[0] : null;

        if (!field?.matches('input:not([type="hidden"]), select, textarea') || field.disabled) {
            return;
        }

        field.id ||= message.id + '-input';
        field.setAttribute('aria-invalid', 'true');
        const hint = field.getAttribute('aria-describedby');
        field.setAttribute('aria-describedby', hint ? hint + ' ' + message.id : message.id);

        const link = document.createElement('a');
        link.href = '#' + field.id;
        link.textContent = message.textContent;
        message.replaceChildren(link);
    });

    const createProduct = document.querySelector('[data-create-product]');
    const photos = document.getElementById('product-images');
    const previews = document.getElementById('photo-previews');
    if (photos) {
        const error = document.getElementById('photo-error');
        const fileLimit = Number(photos.dataset.fileLimit);
        const postLimit = Number(photos.dataset.postLimit);
        const fileCount = Number(photos.dataset.fileCount);

        const template = document.getElementById('photo-preview');
        const empty = document.getElementById('empty-product-images');

        const validatePhotos = () => {
            const files = [...photos.form.querySelectorAll('input[type=file]')].flatMap(input => [...input.files]);
            const oversized = files.find(file => file.size > fileLimit);
            let message = '';

            if (oversized) {
                message = `${oversized.name} exceeds the ${fileLimit / 1048576} MB limit. Choose a smaller photo.`;
            } else if (!createProduct && files.length > fileCount) {
                message = `Select up to ${fileCount} photos at a time. You can add more after saving.`;
            } else if (!createProduct && postLimit > 0 && files.reduce((total, file) => total + file.size, 0) >= postLimit) {
                message = `The whole form must be under ${postLimit / 1048576} MB. Select fewer photos and add the rest after saving.`;
            }

            previews.querySelectorAll('img').forEach(image => URL.revokeObjectURL(image.src));
            previews.replaceChildren();
            previews.hidden = !photos.files.length;
            if (empty) {
                empty.hidden = files.length > 0;
            }

            for (const file of photos.files) {
                const preview = template.content.firstElementChild.cloneNode(true);
                const image = preview.querySelector('img');
                image.alt = file.name;
                image.addEventListener('error', () => {
                    preview.querySelector('small').textContent = 'Preview unavailable';
                });
                image.src = URL.createObjectURL(file);
                previews.append(preview);
            }

            photos.setCustomValidity(message);
            photos.setAttribute('aria-invalid', String(Boolean(message)));
            error.textContent = message;
            error.hidden = !message;
        };
        photos.form.addEventListener('change', event => {
            if (event.target.type === 'file') validatePhotos();
        });
    }

    if (createProduct && photos) {
        createProduct.addEventListener('submit', async (event) => {
            const submit = createProduct.querySelector('[type="submit"]');
            if (submit.disabled) {
                event.preventDefault();
                return;
            }

            const inputs = [photos, ...createProduct.querySelectorAll('[data-option]')];
            const files = inputs.flatMap(input => [...input.files].map(file => ({ file, option: input.dataset.option })));
            if (!files.length) {
                return;
            }

            event.preventDefault();
            const data = new FormData(createProduct);
            inputs.forEach(input => data.delete(input.name));
            const progress = createProduct.querySelector('[data-save-progress]');
            const error = createProduct.querySelector('[data-save-error]');
            const controls = Array.from(createProduct.elements).filter(control => !control.disabled);
            controls.forEach(control => control.disabled = true);
            error.hidden = true;
            progress.hidden = false;
            progress.textContent = 'Saving product details…';
            let product;
            let currentFile;
            let photoStatus;

            try {
                product = await saveProductRequest(createProduct.action, data);
                for (const [index, { file, option }] of files.entries()) {
                    currentFile = file.name;
                    photoStatus = previews.children[index]?.querySelector('small');
                    if (photoStatus) {
                        photoStatus.textContent = 'Uploading…';
                    }
                    progress.textContent = `Product saved. Uploading photo ${index + 1} of ${files.length}…`;
                    const body = new FormData();
                    body.append('_token', data.get('_token'));
                    body.append('images[]', file);
                    if (option !== undefined) body.append('variant_id', product.variantIds[option]);
                    await saveProductRequest(product.upload, body);
                    if (photoStatus) {
                        photoStatus.textContent = 'Uploaded';
                    }
                }
                progress.textContent = 'Product and photos saved.';
                window.location.replace(product.index);
            } catch (failure) {
                progress.hidden = true;
                error.hidden = false;
                if (photoStatus) {
                    photoStatus.textContent = 'Upload unconfirmed';
                }
                if (product) {
                    error.textContent = `Product saved. Could not confirm upload of ${currentFile}. ${failure.message} `;
                    const link = document.createElement('a');
                    link.href = product.edit;
                    link.textContent = 'Edit this product to check and add missing photos.';
                    error.append(link);
                } else {
                    controls.forEach(control => control.disabled = false);
                    error.textContent = failure.message;
                }
                error.scrollIntoView({ block: 'center' });
            }
        });
    }

    const description = document.getElementById('short-description');
    const limitHint = document.getElementById('description-limit');

    if (description && limitHint) {
        const limit = Number(limitHint.dataset.limit);
        const updateCount = () => {
            const count = Array.from(description.value).length;
            const over = count > limit;
            limitHint.textContent = over
                ? `${count} / ${limit} characters. Move ${count - limit} ${count - limit === 1 ? 'character' : 'characters'} to Full Description.`
                : `${count} / ${limit} characters`;
            description.setCustomValidity(over ? limitHint.textContent : '');
            description.setAttribute('aria-invalid', String(over));
        };
        description.addEventListener('input', updateCount);
        updateCount();
    }

    const adminPasswordToggle = document.querySelector('[data-admin-password-toggle]');
    const adminPasswordInput = document.getElementById('login-password');

    if (adminPasswordToggle && adminPasswordInput) {
        adminPasswordToggle.addEventListener('click', () => {
            const showPassword = adminPasswordInput.type === 'password';

            adminPasswordInput.type = showPassword ? 'text' : 'password';
            adminPasswordToggle.setAttribute('aria-label', showPassword ? 'Hide password' : 'Show password');
        });

        adminPasswordToggle.hidden = false;
    }

    const adminMenuButton = document.querySelector('.admin-menu-button');

    adminMenuButton?.addEventListener('click', () => {
        const isOpen = adminMenuButton.closest('.admin-sidebar').classList.toggle('is-open');
        adminMenuButton.setAttribute('aria-expanded', String(isOpen));
    });

    const menuButton =
        document.querySelector('.mobile-menu-button');

    const mobileNav =
        document.querySelector('.nb-nav');


    if (menuButton && mobileNav) {
        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && mobileNav.classList.contains('is-open')) {
                mobileNav.classList.remove('is-open');
                menuButton.setAttribute('aria-expanded', 'false');
                menuButton.focus();
            }
        });

        menuButton.addEventListener('click', () => {

            const isOpen = mobileNav.classList.toggle('is-open');
            menuButton.setAttribute('aria-expanded', String(isOpen));

        });

    }

});

/*
|--------------------------------------------------------------------------
| Product Gallery
|--------------------------------------------------------------------------
*/

document.addEventListener('click', (event) => {

    const thumbnail =
        event.target.closest('.product-thumbnail');

    if (!thumbnail) {
        return;
    }

    const mainImage =
        document.getElementById('mainProductImage');

    if (!mainImage) {
        return;
    }

    mainImage.hidden = false;
    document.getElementById('missing-option-photo').hidden = true;
    mainImage.src = thumbnail.dataset.image;

    document
        .querySelectorAll('.product-thumbnail')
        .forEach((item) => {
            item.classList.remove('active');
        });

    thumbnail.classList.add('active');

});


/*
|--------------------------------------------------------------------------
| Quantity Selector
|--------------------------------------------------------------------------
*/

document.addEventListener('click', (event) => {

    const minus =
        event.target.closest('.quantity-minus');

    const plus =
        event.target.closest('.quantity-plus');


    if (!minus && !plus) {
        return;
    }


    const selector =
        event.target.closest('.quantity-selector');

    const input =
        selector?.querySelector('.quantity-input');


    if (!input) {
        return;
    }


    let quantity =
        parseInt(input.value || '1', 10);


    if (plus) {
        quantity++;
    }


    if (minus) {
        quantity =
            Math.max(
                1,
                quantity - 1
            );
    }


    input.value = Math.min(Number(input.max), quantity);

});

/*
|--------------------------------------------------------------------------
| Admin Product Variants
|--------------------------------------------------------------------------
*/

document.addEventListener('DOMContentLoaded', () => {

    const addVariantButton =
        document.getElementById('addVariant');

    const variantRows =
        document.getElementById('variantRows');


    if (!addVariantButton || !variantRows) {
        return;
    }


    let index = variantRows.querySelectorAll('.variant-admin-row').length;
    const template = document.getElementById('variant-template');

    addVariantButton.addEventListener('click', () => {
        variantRows.insertAdjacentHTML('beforeend', template.innerHTML.replaceAll('__INDEX__', String(index++)));
        createIcons({ icons: { Trash2 }, root: variantRows.lastElementChild });
        variantRows.lastElementChild.querySelector('input[type=text]').focus();
    });

    function clearPreviews(row) {
        const previews = row.querySelector('.variant-previews');
        previews.querySelectorAll('img').forEach(image => URL.revokeObjectURL(image.src));
        previews.replaceChildren();
        return previews;
    }

    variantRows.addEventListener('change', event => {
        const input = event.target;
        if (input.matches('[data-use-colour]')) {
            input.closest('.variant-gallery').querySelector('[type=color]').disabled = !input.checked;
        }
        if (input.matches('[data-option]')) {
            const previews = clearPreviews(input.closest('.variant-admin-row'));
            for (const file of input.files) {
                const image = document.createElement('img');
                image.src = URL.createObjectURL(file);
                image.alt = file.name;
                previews.append(image);
            }
        }
    });

    variantRows.addEventListener('click', event => {
        const button = event.target.closest('.remove-variant');
        if (!button) return;
        const row = button.closest('.variant-admin-row');
        clearPreviews(row);
        row.remove();
        document.getElementById('product-images').dispatchEvent(new Event('change', { bubbles: true }));
    });
});

/*
|--------------------------------------------------------------------------
| Admin Product Image Sorting
|--------------------------------------------------------------------------
*/

document.addEventListener('DOMContentLoaded', () => {

    const imageManager =
        document.getElementById(
            'productImageManager'
        );


    if (!imageManager) {
        return;
    }


    let draggedItem = null;


    imageManager.addEventListener(
        'dragstart',
        event => {

            const item =
                event.target.closest(
                    '.admin-image-item'
                );


            if (!item) {
                return;
            }


            draggedItem = item;

            item.classList.add(
                'is-dragging'
            );


            event.dataTransfer.effectAllowed =
                'move';

        }
    );


    imageManager.addEventListener(
        'dragend',
        event => {

            const item =
                event.target.closest(
                    '.admin-image-item'
                );


            item?.classList.remove(
                'is-dragging'
            );


            draggedItem = null;


            saveImageOrder(
                imageManager
            );

        }
    );


    imageManager.addEventListener(
        'dragover',
        event => {

            event.preventDefault();


            if (!draggedItem) {
                return;
            }


            const afterElement =
                getDragAfterElement(
                    imageManager,
                    event.clientX,
                    event.clientY
                );


            if (!afterElement) {

                imageManager.appendChild(
                    draggedItem
                );

            } else {

                imageManager.insertBefore(
                    draggedItem,
                    afterElement
                );

            }

        }
    );


    function getDragAfterElement(
        container,
        x,
        y
    ) {

        const elements = [
            ...container.querySelectorAll(
                '.admin-image-item:not(.is-dragging)'
            ),
        ];


        let closest = {
            offset: Number.NEGATIVE_INFINITY,
            element: null,
        };


        elements.forEach(element => {

            const box =
                element.getBoundingClientRect();


            const rowDistance =
                y -
                box.top -
                box.height / 2;


            const columnDistance =
                x -
                box.left -
                box.width / 2;


            const distance =
                Math.abs(rowDistance) >
                box.height / 2
                    ? rowDistance
                    : columnDistance;


            if (
                distance < 0
                && distance > closest.offset
            ) {

                closest = {
                    offset: distance,
                    element,
                };

            }

        });


        return closest.element;
    }


    async function saveImageOrder(
        container
    ) {

        const url =
            container.dataset.sortUrl;


        if (!url) {
            return;
        }


        const orderError = document.getElementById('image-order-error');
        orderError.hidden = true;

        const images = [
            ...container.querySelectorAll(
                '.admin-image-item'
            ),
        ].map(item =>
            Number(
                item.dataset.imageId
            )
        );


        const csrfToken =
            document.querySelector(
                'meta[name="csrf-token"]'
            )?.content;


        try {

            const response =
                await fetch(
                    url,
                    {
                        method: 'POST',

                        headers: {
                            'Content-Type':
                                'application/json',

                            'Accept':
                                'application/json',

                            'X-CSRF-TOKEN':
                                csrfToken,
                        },

                        body: JSON.stringify({
                            images,
                        }),
                    }
                );


            if (!response.ok) {
                throw new Error(
                    'Unable to save image order.'
                );
            }


            container.classList.add(
                'order-saved'
            );


            setTimeout(
                () => {

                    container.classList.remove(
                        'order-saved'
                    );

                },
                900
            );

        } catch (error) {

            console.error(error);

            orderError.hidden = false;

        }

    }

});

const checkout = document.querySelector('[data-checkout]');
if (checkout) {
    const refreshCheckout = () => {
        const pickup = checkout.elements.delivery_method.value === 'pickup';
        const chat = checkout.elements.payment_method.value === 'whatsapp';
        checkout.target = chat ? '_blank' : '_self';
        checkout.querySelector('[data-address]').hidden = pickup;
        checkout.querySelectorAll('[data-address] input, [data-address] select').forEach(input => {
            input.disabled = pickup;
            input.required = !pickup && input.name !== 'address_line2';
        });
        checkout.querySelector('[data-disclosure]').hidden = !chat;
        const cost = checkout.querySelector('[data-cost]');
        const charge = pickup ? 0 : checkout.elements.delivery_zone.selectedOptions[0]?.dataset.charge;
        const format = new Intl.NumberFormat('en-IN', { style: 'currency', currency: 'INR' });
        cost.textContent = charge === undefined
            ? 'Select a delivery distance to see your total. Nursery pickup is free.'
            : `Delivery ${format.format(charge)} · Total ${format.format(Number(cost.dataset.subtotal) + Number(charge))}`;
        checkout.querySelector('button[type=submit]').textContent = chat ? 'Send Order on WhatsApp' : 'Place order';
    };
    checkout.addEventListener('change', refreshCheckout);
    refreshCheckout();
}
document.addEventListener('click', event => {
    document.querySelectorAll('.nb-nav details[open]').forEach(menu => {
        if (!menu.contains(event.target)) menu.open = false;
    });
});
const filter = document.querySelector('.nb-filter');
if (filter) {
    const phone = matchMedia('(max-width:720px)');
    const header = document.querySelector('.nb-top');
    filter.open = !phone.matches;
    phone.addEventListener('change', () => { filter.open = !phone.matches; });
    new ResizeObserver(() => {
        document.documentElement.style.setProperty('--header-height', header.offsetHeight + 'px');
    }).observe(header);
    document.addEventListener('click', event => {
        if (phone.matches && !filter.contains(event.target)) filter.open = false;
    });
    document.addEventListener('keydown', event => {
        if (event.key === 'Escape' && phone.matches && filter.open) {
            filter.open = false;
            filter.querySelector('summary').focus();
        }
    });
}
const buy = document.querySelector('.product-detail-content [data-buy]');
if (buy) {
    const url = new URL(buy.href);
    const message = url.searchParams.get('text');
    buy.addEventListener('click', () => {
        const option = document.querySelector('[name=variant_id]:checked')?.dataset.name || '';
        const count = document.querySelector('.product-cart-form [name=quantity]').value;
        url.searchParams.set('text', message + ' ' + option + ' × ' + count);
        buy.href = url;
    });
}
const photos = [...document.querySelectorAll('[data-zoom]')];
function showPhoto(index) {
    const dialog = document.createElement('dialog');
    dialog.className = 'nb-lightbox';
    const image = (photos[index].querySelector('img') || photos[index]).cloneNode();
    image.removeAttribute('id');
    image.removeAttribute('role');
    dialog.append(image);
    const close = document.createElement('button');
    close.textContent = 'Close';
    close.onclick = () => dialog.close();
    dialog.append(close);
    if (photos.length > 1) {
        const next = document.createElement('button');
        next.textContent = 'Next →';
        next.onclick = () => {
            index = (index + 1) % photos.length;
            const photo = photos[index].querySelector('img');
            image.src = photo.src;
            image.alt = photo.alt;
        };
        dialog.append(next);
    }
    dialog.onclose = () => dialog.remove();
    document.body.append(dialog);
    dialog.showModal();
}
photos.forEach((photo, index) => {
    photo.onclick = () => showPhoto(index);
    if (photo.tagName === 'IMG') photo.onkeydown = event => {
        if (event.key === 'Enter') showPhoto(index);
    };
});
document.querySelector('[data-gallery]')?.addEventListener('click', () => showPhoto(0));
const lines = document.querySelector('[data-lines]');
if (lines) {
    let index = Number(lines.dataset.index);
    document.querySelector('[data-add]').onclick = () => {
        const line = lines.firstElementChild.cloneNode(true);
        line.querySelector('select').name = 'items[' + index + '][product]';
        line.querySelector('select').selectedIndex = 0;
        const quantity = line.querySelector('[name$="[quantity]"]');
        const price = line.querySelector('[name$="[unit_price]"]');
        quantity.name = 'items[' + index + '][quantity]';
        quantity.value = 1;
        price.name = 'items[' + index + '][unit_price]';
        price.value = '';
        index++;
        lines.append(line);
    };
    lines.onclick = event => {
        if (event.target.matches('[data-remove]') && lines.children.length > 1) event.target.closest('.nb-line').remove();
    };
}
function refreshVariant() {
    const selected = document.querySelector('.product-cart-form [name=variant_id]:checked');
    if (!selected) return;

    const chosen = document.getElementById('chosen-colour');
    if (chosen) chosen.textContent = 'Selected: ' + selected.dataset.name;

    const thumbnails = [...document.querySelectorAll('[data-gallery-option]')];
    const matching = thumbnails.filter(item => item.dataset.galleryOption === selected.value);
    const gallery = matching.length ? matching : thumbnails.filter(item => !item.dataset.galleryOption);
    const missing = document.getElementById('missing-option-photo');
    if (missing && thumbnails.length) {
        missing.hidden = gallery.length > 0;
        document.getElementById('mainProductImage').hidden = !gallery.length;
    }
    const first = gallery.find(item => item.dataset.primary === '1') || gallery[0];
    first?.click();

    if (!selected.dataset.price) return;
    const price = document.querySelector('.product-detail-price');
    price.querySelector('strong').textContent = '₹' + Number(selected.dataset.price).toLocaleString('en-IN');
    price.querySelector('span')?.remove();
}
document.querySelectorAll('.product-cart-form [name=variant_id]').forEach(input => input.addEventListener('change', refreshVariant));
refreshVariant();


async function saveProductRequest(url, body) {
    const controller = new AbortController();
    const timer = setTimeout(() => controller.abort(), 60000);
    let response;
    let result;
    try {
        response = await fetch(url, {
            method: 'POST',
            headers: { Accept: 'application/json' },
            body,
            signal: controller.signal,
        });
        result = await response.json().catch(() => null);
    } catch {
        throw new Error('The server did not respond. Check Products before retrying.');
    } finally {
        clearTimeout(timer);
    }

    if (response.status === 422 && result?.errors) {
        throw new Error(Object.values(result.errors).flat().join(' '));
    }
    if (response.status === 413) {
        throw new Error('The upload exceeds the server limit. Choose a smaller image.');
    }
    if ([401, 419].includes(response.status)) {
        throw new Error('Your session expired. Sign in again.');
    }
    if (response.status !== 201 || !(result?.saved || result?.upload)) {
        throw new Error('The server could not confirm the save. Check Products before retrying.');
    }
    return result;
}
