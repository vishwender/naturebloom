import { createIcons, icons } from 'lucide';

createIcons({
    icons,
});


document.addEventListener('DOMContentLoaded', () => {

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

    const menuButton =
        document.querySelector('.mobile-menu-button');

    const mobileNav =
        document.querySelector('.mobile-nav');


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

    mainImage.src =
        thumbnail.dataset.image;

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


    input.value = quantity;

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


    let index =
        variantRows.querySelectorAll(
            '.variant-admin-row'
        ).length;


    addVariantButton.addEventListener(
        'click',
        () => {

            const row =
                document.createElement('div');

            row.className =
                'variant-admin-row';


            row.innerHTML = `

                <div class="admin-field">

                    <label>Name</label>

                    <input
                        type="text"
                        name="variants[${index}][name]"
                        placeholder="Example: Medium">

                </div>


                <div class="admin-field">

                    <label>Price</label>

                    <input
                        type="number"
                        step="0.01"
                        min="0"
                        name="variants[${index}][price]">

                </div>


                <div class="admin-field">

                    <label>Stock</label>

                    <input
                        type="number"
                        min="0"
                        value="0"
                        name="variants[${index}][stock_quantity]">

                </div>


                <button
                    type="button"
                    class="remove-variant">

                    ×

                </button>

            `;


            variantRows.appendChild(row);

            index++;

        }
    );


    variantRows.addEventListener(
        'click',
        event => {

            const removeButton =
                event.target.closest(
                    '.remove-variant'
                );


            if (!removeButton) {
                return;
            }


            removeButton
                .closest(
                    '.variant-admin-row'
                )
                ?.remove();

        }
    );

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

            alert(
                'Image order could not be saved.'
            );

        }

    }

});
