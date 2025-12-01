# Implementation Plan - AKPLL Fixes

This plan addresses the 5 specific issues requested to improve the AKPLL web application.

## User Review Required
> [!IMPORTANT]
> **QR Scanner on Network**: The camera access API (`getUserMedia`) requires a **Secure Context** (HTTPS or localhost). Accessing via `http://192.168.x.x` will **block the camera**.
> **Solution**: We will enable Network Access for the UI, but for the Camera to work on a phone, you must either:
> 1. Use `localhost` (USB Debugging/Port Forwarding).
> 2. Configure HTTPS (Self-signed certs).
> 3. Use a tunnel like `ngrok`.
>
> **We will configure the app to allow network connections, but please be aware of this browser security limitation.**

## Proposed Changes

### Frontend (`c:\laragon\www\AKPLL\frontend`)

#### [MODIFY] [vite.config.js](file:///c:/laragon/www/AKPLL/frontend/vite.config.js)
- Enable `server.host: true` to allow network access.

#### [MODIFY] [src/components/scan/QRScanner.vue](file:///c:/laragon/www/AKPLL/frontend/src/components/scan/QRScanner.vue) (and others)
- Remove explicit imports of `defineProps` and `defineEmits`.
- Add error handling for Camera permission errors.

#### [MODIFY] [src/App.vue](file:///c:/laragon/www/AKPLL/frontend/src/App.vue) / Layouts
- Improve responsive classes (Tailwind) for mobile sidebar/navigation.

#### [MODIFY] [src/components/laporan/ReportTable.vue](file:///c:/laragon/www/AKPLL/frontend/src/components/laporan/ReportTable.vue)
- Debug report display logic.
- Ensure "Export to Excel" button calls the correct backend endpoint.

### Backend (`c:\laragon\www\AKPLL\backend`)

#### [MODIFY] [routes/api.php](file:///c:/laragon/www/AKPLL/backend/routes/api.php)
- Verify `export-excel` route exists and points to the correct controller.

#### [MODIFY] [app/Http/Controllers/ReportController.php](file:///c:/laragon/www/AKPLL/backend/app/Http/Controllers/ReportController.php)
- Ensure `maatwebsite/excel` is correctly implemented for export.

## Verification Plan

### Automated Tests
- Run `npm run dev` and check for console warnings (Vue macros).

### Manual Verification
1. **Network**: Access `http://<YOUR_IP>:5173` from a phone.
2. **Responsive**: Resize browser window to mobile size.
3. **QR**: Test camera on `localhost` and `192.168.1.17`.
4. **Reports**: Click "Export Excel" and verify download.
