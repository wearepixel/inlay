# Changelog

## Unreleased

- Renamed the package from `wearepixel/inlay` to `wearepixel/laravel-inlay`. The `WeArePixel\Inlay` namespace, the `inlay` config and the `inlay:*` commands are unchanged.
- Now requires PHP 8.3+ and Laravel 12 or 13.
- Added `inlay.user_key_type`, so apps whose users have UUID, ULID or string keys can record who published a page or authored a section.
- The admin is now locked by default. `inlay.admin.ability` defaults to `inlay.manage-pages`, and nobody can open the admin until your app defines that ability. Set it to `false` to rely on the route middleware alone.
- Deleting a page from the page list now checks the ability for that page.
- Every table is now prefixed with `inlay_`, so Inlay no longer claims `pages`. To keep the names an existing install uses, set them in `inlay.tables` before you update.
- Fixed: restoring a version left the old title and search details in the settings form, and saving the form wrote them back.
- Fixed: deleting the only page on the last page of the list showed an empty list.
- Fixed: markup added by a browser extension could swap the editor's sidebar panes.
- Added events for a page being created, published, restored, deleted or having its settings changed, and for a changed site setting. Each says who did it.
- Fixed: two versions published in the same second could show the older one.
- Reworked the admin. The page editor now has Content, Settings and History tabs; deleting and restoring ask first in a dialog that says what will happen; the page list, forms and editor work on a phone. If you published Inlay's views with `vendor:publish`, delete your copies or publish them again.
- Added `inlay.admin.timezone` for the dates editors see.
- A field without a `label()` now gets one from its name.
- Fixed: the page list's Previous and Next links lost the search and could lead to an error page.
- Rich text fields now have a visual editor in place of an HTML box: headings, bold, italic, underline, lists, quotes, links and undo.
- Fixed: rich text over 20,000 characters lost its end when saved.
- Fixed: `tel:` links were removed from rich text and link fields.
- Fixed: a page's title and search details changed on the live site as soon as they were saved. They now wait for the next publish, as documented. A title you saved without publishing goes back to the last published one until you publish the page again. If you render pages from your own route, pass your view `$page->asPublished()`.
- The page list shows the date each page changed, and how many pages there are.
- Site settings pair short fields only when two sit together, so a field on its own takes the full width.
- Lists of links have column headings and a clear button, and each control says which link it belongs to.
- Dialogs cannot be closed while their action is running.
- A new page opens with the cursor in the title, and its buttons stay in view as you scroll.
- Your app can add an introduction under each admin heading in its translations.
- Security: someone who could already edit pages could upload a file that was not an image, such as an HTML page, by sending a crafted request.
- Security: where the ability limits an editor to certain pages, they could still replace a homepage they were not allowed to edit.
