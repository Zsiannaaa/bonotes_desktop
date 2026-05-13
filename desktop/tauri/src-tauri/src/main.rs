#![cfg_attr(not(debug_assertions), windows_subsystem = "windows")]

use tauri::{Manager, WebviewWindowBuilder, WebviewUrl};

fn main() {
    tauri::Builder::default()
        .setup(|app| {
            let window = app.get_webview_window("main");
            if let Some(win) = window {
                let _ = win.set_title("BoNotes Desktop");
                return Ok(());
            }

            let _ = WebviewWindowBuilder::new(app, "main", WebviewUrl::default())
                .title("BoNotes Desktop")
                .inner_size(1200.0, 800.0)
                .min_inner_size(980.0, 680.0)
                .center()
                .build();

            Ok(())
        })
        .run(tauri::generate_context!())
        .expect("error while running BoNotes Desktop");
}
