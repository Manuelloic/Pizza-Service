<?php
header("Content-type: text/html");

$year = date("Y");

echo <<<HTML
<!DOCTYPE html>
<html lang="de">
    <head>
        <meta charset="UTF-8"/>
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>EWA Repository</title>
        <link rel="stylesheet" href="index.css">
        <script src="logic.js"></script>
    </head>
    <body>
        <main class="main-container">
            <div class="main-wrapper">
                <header>
                    <h1>EWA Repository</h1>
                    <button class="dark-toggle" id="darkToggleBtn" onclick="toggleDarkMode()" title="Dark Mode umschalten" aria-label="Dark Mode umschalten">
                        <svg id="sun" viewBox="0 0 30 30" width="24" height="24" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
                            <defs>
                            <line
                                id="ray"
                                stroke="currentColor"
                                stroke-width="2"
                                stroke-linecap="round"
                                x1="15"
                                y1="1"
                                x2="15"
                                y2="4"
                            />
                            </defs>

                            <circle cx="15" cy="15" r="6" fill="currentColor" />
                            <use href="#ray" transform="rotate(0 15 15)" />
                            <use href="#ray" transform="rotate(45 15 15)" />
                            <use href="#ray" transform="rotate(90 15 15)" />
                            <use href="#ray" transform="rotate(135 15 15)" />
                            <use href="#ray" transform="rotate(180 15 15)" />
                            <use href="#ray" transform="rotate(225 15 15)" />
                            <use href="#ray" transform="rotate(270 15 15)" />
                            <use href="#ray" transform="rotate(315 15 15)" />
                        </svg>
                        <svg id="moon" viewBox="0 0 30 30" width="24" height="24" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
                            <path
                                fill="currentColor"
                                d="
                                M 23, 5
                                A 12 12 0 1 0 23, 25
                                A 12 12 0 0 1 23, 5"
                            />
                        </svg>
                    </button>
                </header>
                <hr>
                <p>Diese Serverumgebung basiert auf Apache und stellt Ihnen unter anderem PHP, MariaDB und phpMyAdmin zur Verfügung. Die folgenden Ordner helfen Ihnen beim Arbeiten mit den bereitgestellten Inhalten:</p>
                <ul>
                    <li>Ihre Praktikumsaufgaben bearbeiten Sie im Ordner <b>Praktikum</b>.</li>
                    <li>Nutzen Sie den Ordner <b>Spielwiese</b>, um Dinge auszuprobieren und mit Vorlesungsdemos zu experimentieren.</li>
                    <li>Im Ordner <b>Klausuren</b> finden Sie frühere Prüfungsaufgaben.</li>
                    <li>Viele hilfreiche Beispiele finden Sie im Ordner <b>Demos</b>.</li>
                </ul>
                <p>Viel Erfolg!</p>
                <div class="flex-container">
                    <a class="flex-item flex-item--warning" href="./Praktikum">Praktikum</a>
                    <a href="./Spielwiese" class="flex-item">Spielwiese</a>
                </div>
                <div class="flex-container">
                    <a href="./Klausuren" class="flex-item">Klausuren</a>
                    <a href="./Demos" class="flex-item">Demos</a>
                </div>
                <div class="flex-container">
                    <a href="http://localhost/phpmyadmin" class="flex-item" target="_blank">Datenbanken</a>
                    <a href="https://lernen.h-da.de/course/view.php?id=18875" class="flex-item" target="_blank">Moodlekurs</a>
                </div>
                <footer>
                    &copy; $year Hochschule Darmstadt
                </footer>
            </div>
        </main>
    </body>
</html>
HTML;