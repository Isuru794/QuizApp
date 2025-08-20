import React from "react";
import { createRoot } from "react-dom/client";
import "../css/app.css"; // tailwind
import App from "./App"; // ✅ correct import now

const root = createRoot(document.getElementById("app"));
root.render(<App />);
