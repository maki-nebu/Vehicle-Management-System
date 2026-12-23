# Dashboard Style Guide

## Design Reference
The dashboard is now styled like the Usefy financial app design you showed:
- Mobile-first layout
- Large gradient card for key metric
- Quick action buttons
- Recent activity list
- Bottom navigation bar
- Clean, modern aesthetic

## Layout Structure

### Top Header
```
┌──────────────────────────────────┐
│ 🔵 Good Morning        🔔        │
│ Driver Name                      │
└──────────────────────────────────┘
```

### Main Card (Gradient)
```
┌────────────────────────────────────┐
│ Total Trips         👁️           │
│                                   │
│ 5                                 │
│                                   │
│ ↗️ +2 completed  ••• 4829         │
└────────────────────────────────────┘
(Gradient: Cyan → Green with shadow)
```

### Quick Actions
```
┌─────────────────────────────────┐
│  ⭕   ⭕   ⭕   ⭕            │
│ Start Trip / Assign / Fuel / Alerts
│  (60x60 white circles, grey border) │
└─────────────────────────────────┘
```

### Recent Activity
```
┌────────────────────────────────────┐
│ Recent Activity              See All│
├────────────────────────────────────┤
│ 🟢 Trip to Downtown   Today 9:30AM │
│    12 km                           │
├────────────────────────────────────┤
│ 🟠 Fuel Request       Yesterday     │
│    +50L                            │
├────────────────────────────────────┤
│ ✅ Trip Completed     Sep 28, 2024  │
│    +5                              │
└────────────────────────────────────┘
```

### Bottom Navigation (Mobile)
```
┌─────────────────────────────────┐
│ 🏠    📊    💳    👤           │
│Home   Stats  Cards  Profile     │
└─────────────────────────────────┘
(Selected item shows in cyan)
```

## Color Palette

| Element | Color | Hex |
|---------|-------|-----|
| Dark Background | Navy | #0F172A |
| Light Background | Off-white | #F9FAFB |
| Cards | White | #FFFFFF |
| Primary Accent | Cyan | #06B6D4 |
| Success | Green | #10B981 |
| Warning | Orange | #FFA500 |
| Text Dark | Dark Grey | #111827 |
| Text Light | Light Grey | #6B7280 |

## Key Features

### 1. Responsive Design
- Adapts to mobile screens
- Full-width cards
- Stacked layout (no sidebars for mobile)

### 2. Gradient Card
- Uses cyan and green gradient
- Creates visual hierarchy
- Shadow effect for depth

### 3. Interactive Elements
- Quick action buttons are clickable
- Bottom nav handles navigation
- "See All" link goes to Trip History

### 4. Visual Consistency
- Rounded corners (12-24px)
- Consistent spacing (8, 12, 16, 24px)
- Shadow effects for depth
- Color-coded activity items

## Typography

| Usage | Size | Weight |
|-------|------|--------|
| Main Heading | 36pt | Bold |
| Section Title | 16pt | Bold |
| Label | 12pt | Semi-bold |
| Subtitle | 11pt | Regular |
| Bottom Nav | 10pt | Semi-bold |

## Spacing

| Item | Padding | Margin |
|------|---------|--------|
| Header | 16px all | - |
| Main Card | 24px all | - |
| Actions | - | 8px between |
| Activity | 12px all | 12px bottom |
| Bottom Nav | 12px vert, 8px horiz | - |

## Animation & Interactions

- Button tap: Icon highlight
- Nav selection: Color change to cyan
- Screen transition: Fade + slide (standard Flutter)
- Loading: CircularProgressIndicator (centered)

## Comparison with Original

| Aspect | Original | New |
|--------|----------|-----|
| Layout | Desktop sidebar | Mobile bottom nav |
| Main Card | Text-based | Large gradient card |
| Stats | Grid layout | Single prominent card |
| Navigation | Sidebar menu | Bottom tab bar |
| Space Usage | Efficient desktop | Clean mobile |
| Visual Hierarchy | Equal weight | Prominent card |

## Notes
✅ Mobile-first design
✅ Modern financial app aesthetic
✅ Clean card-based layout
✅ Prominent gradient card
✅ Quick action buttons
✅ Bottom navigation
✅ All colors match VMS theme
