# CMS Editor - Undo/Redo System Documentation

## Overview

The CMS editor now features a complete undo/redo system with state management for ALL operations:
- ✏️ **Content edits** (text, images, links)
- 🎨 **Color changes** (section backgrounds)
- ➕ **Add sections**
- ➖ **Delete sections**

## Features

### 1. Undo/Redo
- **Undo**: Cmd+Z (Mac) or Ctrl+Z (Windows)
- **Redo**: Cmd+Shift+Z (Mac) or Ctrl+Shift+Z (Windows)
- **History Limit**: 50 states
- **Visual Feedback**: Buttons show enabled/disabled state

### 2. State Tracking
Every change creates a new state snapshot:
- Text edits are tracked per keystroke (grouped in history)
- Color changes are tracked immediately
- Section operations (add/delete) are tracked but applied on save

### 3. Save Bar
The floating save bar shows:
- **Status**: Number of changes made
- **Undo button**: Reverts last change
- **Redo button**: Reapplies undone change
- **Discard**: Reloads page (loses all changes)
- **Save Changes**: Applies all changes to server

### 4. Behavior

#### Content Changes (Instant Preview)
- Text editing, image URLs, colors
- Changes appear immediately
- Can be undone/redone instantly
- Only saved to server when clicking "Save Changes"

#### Structural Changes (Applied on Save)
- Adding sections
- Deleting sections
- Tracked in state but require page reload to fully apply
- All operations preserved in order

## How It Works

### State Management
```javascript
class EditorState {
  history[]      // Array of state snapshots
  currentIndex   // Current position in history
  changes{}      // Content changes (key-value pairs)
  sectionOperations[]  // Add/delete operations
}
```

### Workflow
1. User makes a change (edit, color, add/delete)
2. Change is tracked in state
3. New snapshot added to history
4. UI updates (undo/redo buttons, status)
5. On save: All changes sent to server in order
6. Page reloads with new content

## API Endpoints

### Content Changes
```json
POST /admin-api.php
{
  "changes": {
    "pages.home.sections.0.title": "New Title",
    "pages.home.sections.1.bg_color": "#ffffff"
  }
}
```

### Section Operations
```json
POST /admin-api.php
{
  "action": "add_section",
  "page": "home",
  "type": "split",
  "index": 2
}
```

```json
POST /admin-api.php
{
  "action": "delete_section",
  "page": "home",
  "index": 1
}
```

## User Experience

### Making Changes
1. **Edit content**: Click and type (auto-tracked)
2. **Change colors**: Hover section → Click color swatch
3. **Add section**: Click + button → Select template
4. **Delete section**: Hover → Click × button

### Undoing Changes
1. **Click undo** or press Cmd+Z
2. Last change is reverted
3. Can undo up to 50 changes back

### Saving
1. Make any number of changes
2. Review using undo/redo
3. Click "Save Changes" when ready
4. Page reloads with all changes applied

### Discarding
1. Click "Discard"
2. Confirm dialog
3. Page reloads, all changes lost

## Technical Notes

### Why Structural Changes Need Reload
Adding/deleting sections requires:
- PHP template rendering
- DOM structure changes
- Re-indexing all section data

Rather than complex client-side rendering, we:
1. Track operations in order
2. Apply them server-side on save
3. Reload to show final result

This ensures consistency between client and server state.

### Performance
- History is capped at 50 states
- Snapshots use JSON deep copy (fast for typical content)
- No server calls until "Save Changes"

## Future Enhancements
- Drag & drop section reordering
- Real-time preview of section add/delete
- Auto-save drafts
- Collaborative editing
