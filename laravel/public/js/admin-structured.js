(() => {
    // Plain-English names for keys used inside list editors (slides, facts, sections…).
    const LABELS = {
        accentHeadline: 'Highlighted words', headline: 'Headline', eyebrow: 'Small label above the headline',
        description: 'Text', alt: 'Image description', imageAlt: 'Image description', image: 'Image file',
        caption: 'Photo caption', detail: 'Caption detail', primaryLabel: 'Main button text', primaryUrl: 'Main button link',
        secondaryLabel: 'Second button text', secondaryUrl: 'Second button link', label: 'Label', value: 'Number or year',
        suffix: 'Symbol after the number', text: 'Text', heading: 'Heading', paragraphs: 'Paragraphs', title: 'Title',
        url: 'Link', heroSlides: 'Slides', factsItems: 'Facts', companyPrinciples: 'Principles', sections: 'Article sections',
    };
    const SINGULAR = { Slides: 'Slide', Facts: 'Fact', Principles: 'Principle', 'Article sections': 'Section', Paragraphs: 'Paragraph' };
    const humanize = (value) => LABELS[value] ?? String(value)
        .replace(/([a-z0-9])([A-Z])/g, '$1 $2')
        .replace(/[_-]+/g, ' ')
        .replace(/\s+/g, ' ')
        .replace(/^./, (letter) => letter.toUpperCase());
    const singular = (label) => SINGULAR[label] ?? label.replace(/ies$/, 'y').replace(/s$/, '');

    const blankFrom = (sample) => {
        if (Array.isArray(sample)) return [];
        if (sample && typeof sample === 'object') {
            return Object.fromEntries(Object.entries(sample).map(([key, value]) => [key, blankFrom(value)]));
        }
        if (typeof sample === 'boolean') return false;
        return '';
    };

    const imagePickerControl = (value, onChange) => {
        const control = document.createElement('div');
        control.className = 'structured-image-control';
        const preview = document.createElement('img');
        preview.className = 'structured-image-preview';
        preview.alt = '';
        const setPreview = (path) => {
            if (!path) {
                preview.removeAttribute('src');
                preview.hidden = true;
                return;
            }
            preview.src = /^https?:\/\//i.test(path) ? path : `/${path.replace(/^\/+/, '')}`;
            preview.hidden = false;
        };
        setPreview(value);
        const selected = document.createElement('span');
        selected.className = 'structured-image-name';
        selected.textContent = value ? value.split('/').pop() : 'No image selected';
        const actions = document.createElement('div');
        actions.className = 'structured-image-actions';
        const choose = document.createElement('button');
        choose.type = 'button';
        choose.className = 'button button-small button-outline';
        choose.textContent = 'Choose or upload image';
        choose.addEventListener('click', () => {
            window.cmsOpenMediaPicker((item) => {
                onChange(item.value);
                selected.textContent = item.name;
                setPreview(item.url);
                remove.hidden = false;
                return false;
            }, { type: 'images' });
        });
        const remove = document.createElement('button');
        remove.type = 'button';
        remove.className = 'button button-small button-quiet';
        remove.textContent = 'Remove';
        remove.hidden = !value;
        remove.addEventListener('click', () => {
            onChange('');
            selected.textContent = 'No image selected';
            setPreview('');
            remove.hidden = true;
        });
        actions.append(choose, remove);
        control.append(preview, selected, actions);
        return control;
    };

    const scalarControl = (value, label, onChange) => {
        const isImageField = typeof value === 'string' && /(?:image|portrait|photo)$/i.test(label);
        const field = document.createElement(isImageField ? 'div' : 'label');
        field.className = 'structured-field';
        const caption = document.createElement('span');
        caption.textContent = humanize(label);
        field.append(caption);

        if (typeof value === 'boolean') {
            const control = document.createElement('input');
            control.type = 'checkbox';
            control.checked = value;
            control.addEventListener('change', () => onChange(control.checked));
            field.append(control);
            return field;
        }

        if (isImageField) {
            field.append(imagePickerControl(value, onChange));
            return field;
        }

        const longText = typeof value === 'string' && (value.length > 120 || /description|paragraph|summary|text|body|caption|intro|headline/i.test(label));
        const control = document.createElement(longText ? 'textarea' : 'input');
        if (control.tagName === 'INPUT') control.type = typeof value === 'number' ? 'number' : 'text';
        else control.rows = Math.max(3, Math.min(8, Math.ceil((String(value ?? '').length || 80) / 100)));
        control.value = value ?? '';
        control.addEventListener('input', () => onChange(control.type === 'number' ? (control.value === '' ? null : Number(control.value)) : control.value));
        field.append(control);
        return field;
    };

    const renderValue = (value, label, onChange, template = null) => {
        if (Array.isArray(value)) {
            const block = document.createElement('fieldset');
            block.className = 'structured-group structured-list';
            const legend = document.createElement('legend');
            legend.textContent = humanize(label);
            block.append(legend);
            const rows = document.createElement('div');
            rows.className = 'structured-items';
            block.append(rows);
            let items = value;
            let itemTemplate = value.length
                ? blankFrom(value[0])
                : (Array.isArray(template) ? (template.length ? blankFrom(template[0]) : '') : (template ?? ''));

            const redraw = () => {
                rows.replaceChildren();
                items.forEach((item, index) => {
                    const row = document.createElement('div');
                    row.className = 'structured-item';
                    const content = renderValue(item, `${singular(humanize(label))} ${index + 1}`, (next) => {
                        items[index] = next;
                        onChange(items);
                    }, itemTemplate);
                    row.append(content);
                    const remove = document.createElement('button');
                    remove.type = 'button';
                    remove.className = 'button button-small button-quiet structured-remove';
                    remove.textContent = 'Remove';
                    remove.setAttribute('aria-label', `Remove ${singular(humanize(label))} ${index + 1}`);
                    remove.addEventListener('click', () => {
                        items.splice(index, 1);
                        onChange(items);
                        redraw();
                    });
                    row.append(remove);
                    rows.append(row);
                });
            };
            redraw();

            const add = document.createElement('button');
            add.type = 'button';
            add.className = 'button button-small button-outline structured-add';
            add.textContent = `Add ${singular(humanize(label)).toLowerCase()}`;
            add.addEventListener('click', () => {
                const next = itemTemplate && typeof itemTemplate === 'object' ? blankFrom(itemTemplate) : (Array.isArray(itemTemplate) ? (itemTemplate.length ? blankFrom(itemTemplate[0]) : '') : '');
                items = [...items, next];
                onChange(items);
                redraw();
            });
            block.append(add);
            return block;
        }

        if (value && typeof value === 'object') {
            const block = document.createElement('fieldset');
            block.className = 'structured-group';
            const legend = document.createElement('legend');
            legend.textContent = humanize(label);
            block.append(legend);
            const fields = document.createElement('div');
            fields.className = 'structured-fields';
            for (const [key, child] of Object.entries(value)) {
                fields.append(renderValue(child, key, (next) => {
                    value[key] = next;
                    onChange(value);
                }, template && typeof template === 'object' ? template[key] : null));
            }
            block.append(fields);
            return block;
        }

        return scalarControl(value, label, onChange);
    };

    document.querySelectorAll('[data-structured-editor]').forEach((editor) => {
        const valueInput = editor.querySelector('[data-structured-value]');
        const templateInput = editor.querySelector('[data-structured-template]');
        const root = editor.querySelector('[data-structured-root]');
        const label = editor.dataset.label || 'Content';
        if (!valueInput || !root) return;
        let value;
        let template = null;
        try {
            value = JSON.parse(valueInput.value || 'null');
            if (templateInput?.value) template = JSON.parse(templateInput.value);
        } catch {
            const error = document.createElement('p');
            error.className = 'notice notice-error';
            error.textContent = 'This content could not be opened in the structured editor. Please contact your administrator before saving it.';
            editor.append(error);
            return;
        }
        if (value === null || typeof value !== 'object') value = [];
        const update = (next) => {
            value = next;
            valueInput.value = JSON.stringify(value);
        };
        root.append(renderValue(value, label, update, template));
        update(value);
    });

    document.querySelectorAll('[data-page-image-picker]').forEach((root) => {
        const input = root.parentElement.querySelector('[data-page-image-value]');
        if (!input) return;
        root.append(imagePickerControl(input.value, (next) => {
            input.value = next;
            input.dispatchEvent(new Event('change', { bubbles: true }));
        }));
    });

    document.querySelectorAll('[data-cms-page-form]').forEach((form) => {
        let unsaved = false; let submitting = false;
        form.addEventListener('input', () => { unsaved = true; });
        form.addEventListener('change', () => { unsaved = true; });
        form.addEventListener('submit', () => { submitting = true; });
        window.addEventListener('beforeunload', (event) => { if (unsaved && !submitting) { event.preventDefault(); event.returnValue = ''; } });
    });

    document.querySelectorAll('[data-cms-editor-form]').forEach((form) => {
        const status = form.querySelector('[data-editor-status]');
        if (!status) return;
        const updateDirtyState = () => {
            status.textContent = 'Unsaved changes. Choose Save draft or Save & publish.';
        };
        form.addEventListener('input', updateDirtyState);
        form.addEventListener('change', updateDirtyState);
        form.addEventListener('submit', (event) => {
            status.textContent = event.submitter?.hasAttribute('data-editor-publish')
                ? 'Saving your changes and publishing…'
                : 'Saving your draft…';
        });
    });
})();(() => {
    const openButton = document.querySelector('[data-admin-menu-open]');
    const sidebar = document.querySelector('#admin-sidebar');
    const backdrop = document.querySelector('[data-admin-menu-backdrop]');
    const closeMenu = () => { sidebar?.classList.remove('is-open'); if (backdrop) backdrop.hidden = true; openButton?.setAttribute('aria-expanded', 'false'); document.body.classList.remove('admin-menu-open'); openButton?.focus(); };
    openButton?.addEventListener('click', () => { sidebar?.classList.add('is-open'); if (backdrop) backdrop.hidden = false; openButton.setAttribute('aria-expanded', 'true'); document.body.classList.add('admin-menu-open'); sidebar?.querySelector('a,button,summary')?.focus(); });
    backdrop?.addEventListener('click', closeMenu);
    document.addEventListener('keydown', (event) => { if (event.key === 'Escape' && sidebar?.classList.contains('is-open')) closeMenu(); });
    document.querySelectorAll('[data-nav-group]').forEach((group, index) => {
        const key = `geco-admin-nav-${group.dataset.navKey || index}`;
        const saved = localStorage.getItem(key);
        if (group.dataset.navActive === 'true') {
            group.open = true;
            localStorage.setItem(key, 'open');
        } else if (saved !== null) group.open = saved === 'open';
        group.addEventListener('toggle', () => localStorage.setItem(key, group.open ? 'open' : 'closed'));
    });
    document.querySelectorAll('[data-auto-dismiss]').forEach((notice) => setTimeout(() => { notice.classList.add('is-dismissed'); setTimeout(() => notice.remove(), 300); }, 6500));
})();
(() => {
    const dialog = document.querySelector('[data-media-dialog]');
    let activeField = null;
    const grid = dialog?.querySelector('[data-picker-grid]');
    const more = dialog?.querySelector('[data-picker-more]');
    const search = dialog?.querySelector('[data-picker-search]');
    const type = dialog?.querySelector('[data-picker-type]');
    let nextUrl = null;
    const csrf = document.querySelector('meta[name="csrf-token"]')?.content;
    const renderItems = (items) => items.forEach((item) => {
        const button = document.createElement('button'); button.type = 'button'; button.className = 'media-picker-item';
        const preview = item.mime?.startsWith('image/') ? document.createElement('img') : document.createElement('span');
        if (preview.tagName === 'IMG') { preview.src = item.url; preview.alt = ''; } else { preview.className = 'media-picker-file'; preview.textContent = (item.mime || 'File').split('/').pop().toUpperCase(); }
        const name = document.createElement('span'); name.textContent = item.name; button.append(preview, name);
        button.addEventListener('click', () => {
            if (!activeField) return;
            // Galleries and the rich text editor pass their own handler; galleries keep the picker open.
            if (activeField.onPick) {
                const keepOpen = activeField.onPick(item);
                if (keepOpen) { button.classList.add('is-picked'); button.setAttribute('aria-pressed', 'true'); } else dialog.close();
                return;
            }
            activeField.input.value = item.value; activeField.label.textContent = item.name; activeField.input.dispatchEvent(new Event('change', {bubbles:true})); dialog.close();
        });
        grid?.append(button);
    });
    const load = async (url = null, append = false) => {
        if (!grid) return; if (!append) grid.replaceChildren();
        const target = url || `/admin/media/picker?q=${encodeURIComponent(search?.value || '')}&type=${encodeURIComponent(type?.value || '')}`;
        const response = await fetch(target, {headers:{Accept:'application/json'}}); const data = await response.json(); renderItems(data.items || []); nextUrl=data.next_page_url; if(more) more.hidden=!nextUrl;
    };
    document.querySelectorAll('[data-media-picker-open]').forEach((button) => button.addEventListener('click', () => {
        const input=document.getElementById(button.dataset.field); const label=button.parentElement.querySelector('[data-media-selected]'); activeField={input,label}; if (pickerHint) pickerHint.hidden = true; if (pickerDone) pickerDone.hidden = true; dialog.showModal(); load(); search?.focus();
    }));
    const pickerHint = dialog?.querySelector('[data-picker-hint]');
    const pickerDone = dialog?.querySelector('[data-picker-done]');
    // Opened by the gallery field and the rich text "Photo" button (public/js/admin-editor.js).
    window.cmsOpenMediaPicker = (onPick, options = {}) => {
        if (!dialog) return;
        activeField = { onPick };
        if (pickerHint) pickerHint.hidden = !options.multiple;
        if (pickerDone) pickerDone.hidden = !options.multiple;
        if (type) type.value = options.type || '';
        dialog.showModal(); load(); search?.focus();
    };
    dialog?.querySelectorAll('[data-media-close]').forEach((button) => button.addEventListener('click',()=>dialog.close()));
    dialog?.addEventListener('close', () => { if (pickerHint) pickerHint.hidden = true; if (pickerDone) pickerDone.hidden = true; });
    let filterTimer; [search,type].forEach((control)=>control?.addEventListener('input',()=>{clearTimeout(filterTimer);filterTimer=setTimeout(()=>load(),180)}));
    more?.addEventListener('click',()=>nextUrl&&load(nextUrl,true));
    document.querySelectorAll('[data-media-remove]').forEach((button)=>button.addEventListener('click',()=>{const input=document.getElementById(button.dataset.mediaRemove);input.value='';input.dispatchEvent(new Event('change',{bubbles:true}));button.parentElement.querySelector('[data-media-selected]').textContent='No file selected';}));
    dialog?.querySelector('[data-picker-upload]')?.addEventListener('change', async (event)=>{
        const files=event.target.files;if(!files?.length)return;const data=new FormData();data.append('_token',csrf);Array.from(files).forEach((file)=>data.append('files[]',file));
        let status=dialog.querySelector('[data-picker-upload-status]');if(!status){status=document.createElement('p');status.setAttribute('role','status');status.dataset.pickerUploadStatus='';dialog.append(status);}status.textContent='Uploading…';
        try{const response=await fetch('/admin/media',{method:'POST',headers:{Accept:'application/json','X-CSRF-TOKEN':csrf},body:data});if(!response.ok)throw new Error('Upload failed');const result=await response.json();if(result.items?.length===1&&activeField?.onPick){const keepOpen=activeField.onPick(result.items[0]);if(!keepOpen)dialog.close();status.textContent='Image uploaded and selected.';}else if(result.items?.length){renderItems(result.items);status.textContent='Upload complete. Choose the new file above.';}else status.textContent='Upload complete.';}
        catch{status.textContent='Upload failed. Check the file type and try again.';}finally{event.target.value='';}
    });
    // Keep each media field's thumbnail and Remove button in step with its value.
    document.querySelectorAll('[data-media-value]').forEach((input) => {
        const control = input.nextElementSibling;
        const sync = () => {
            const thumb = control?.querySelector('[data-media-thumb]');
            const remove = control?.querySelector('[data-media-remove]');
            const isImage = /\.(jpe?g|png|webp|gif|svg)$/i.test(input.value);
            if (thumb) { thumb.hidden = !isImage; thumb.src = isImage ? '/' + input.value.replace(/^\/+/, '') : ''; }
            if (remove) remove.hidden = input.value === '';
        };
        input.addEventListener('change', sync);
    });

    // Content editor: web address that follows the title, and an unsaved-changes guard.
    // makeSlug mirrors App\\Support\\CmsSlug::make() on the server.
    const makeSlug = (value) => value
        .replace(/['\u2019\u2018`\u00b4]/g, ' ')
        .normalize('NFD').replace(/[\u0300-\u036f]/g, '')
        .toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, '')
        .slice(0, 180).replace(/-+$/, '');

    document.querySelectorAll('[data-cms-editor-form]').forEach((form) => {
        const slug = form.querySelector('[data-slug-input]');
        const toggle = form.querySelector('[data-slug-toggle]');
        const publicUrl = form.querySelector('[data-public-url]');
        const titleKey = form.dataset.titleField;
        const title = titleKey ? form.querySelector(`[name="fields[${titleKey}]"]`) : null;
        const isNew = form.dataset.entryExisting !== '1';
        let slugEditedByHand = !isNew || (slug && slug.value !== '' && slug.value !== makeSlug(title?.value || ''));
        let unsaved = false;
        let submitting = false;

        const showPublicUrl = () => {
            if (!publicUrl || !slug) return;
            publicUrl.textContent = publicUrl.dataset.publicTemplate.replace('__slug__', slug.value || '…');
        };
        const followTitle = () => {
            if (!slug || slugEditedByHand) return;
            slug.value = makeSlug(title?.value || '');
            showPublicUrl();
        };

        title?.addEventListener('input', followTitle);
        slug?.addEventListener('input', () => {
            slugEditedByHand = true;
            slug.value = slug.value.toLowerCase().replace(/[^a-z0-9-]+/g, '-').replace(/-{2,}/g, '-');
            showPublicUrl();
        });
        toggle?.addEventListener('click', () => {
            const unlock = slug.readOnly;
            slug.readOnly = !unlock;
            toggle.textContent = unlock ? 'Lock' : 'Edit';
            toggle.setAttribute('aria-pressed', unlock ? 'true' : 'false');
            if (unlock) slug.focus();
            if (!unlock && isNew && slug.value === '') { slugEditedByHand = false; followTitle(); }
        });
        if (isNew) followTitle(); else showPublicUrl();

        form.addEventListener('input', () => { unsaved = true; });
        form.addEventListener('change', () => { unsaved = true; });
        form.addEventListener('submit', () => { submitting = true; });
        window.addEventListener('beforeunload', (event) => {
            if (unsaved && !submitting) { event.preventDefault(); event.returnValue = ''; }
        });
    });
    const uploadForm=document.querySelector('[data-media-upload-form]');uploadForm?.addEventListener('submit',(event)=>{const input=uploadForm.querySelector('input[type=file]');const progress=uploadForm.querySelector('[data-upload-progress]');const status=uploadForm.querySelector('[data-upload-status]');if(!input?.files?.length||!window.XMLHttpRequest)return;event.preventDefault();const body=new FormData(uploadForm);const xhr=new XMLHttpRequest();xhr.open('POST',uploadForm.action);xhr.upload.onprogress=(e)=>{if(e.lengthComputable){progress.hidden=false;progress.value=Math.round(e.loaded/e.total*100);status.textContent=`Uploading ${progress.value}%`;}};xhr.onload=()=>{if(xhr.status>=200&&xhr.status<400){status.textContent='Upload complete.';location.reload();}else status.textContent='Upload failed. Check the selected files and try again.';};xhr.onerror=()=>status.textContent='Upload failed. Check your connection and try again.';xhr.send(body);});
})();
(() => {
    document.querySelectorAll('[data-section-order]').forEach((list) => {
        const rank = () => list.querySelectorAll('[data-section-row]').forEach((row, index) => { const input=row.querySelector('[data-section-rank]'); if(input) input.value=String(index+1); });
        list.addEventListener('click',(event)=>{const button=event.target.closest('[data-move-up],[data-move-down]');if(!button)return;const row=button.closest('[data-section-row]');if(button.hasAttribute('data-move-up')&&row.previousElementSibling)list.insertBefore(row,row.previousElementSibling);if(button.hasAttribute('data-move-down')&&row.nextElementSibling)list.insertBefore(row.nextElementSibling,row);rank();});
    });
    const sidebar=document.querySelector('#admin-sidebar');document.addEventListener('keydown',(event)=>{if(event.key!=='Tab'||!sidebar?.classList.contains('is-open'))return;const focusable=[...sidebar.querySelectorAll('a[href],button:not([disabled]),summary,[tabindex="0"]')];if(!focusable.length)return;const first=focusable[0],last=focusable.at(-1);if(event.shiftKey&&document.activeElement===first){event.preventDefault();last.focus();}else if(!event.shiftKey&&document.activeElement===last){event.preventDefault();first.focus();}});
})();
