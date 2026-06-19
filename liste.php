<?php
    session_start();
    $connexion = mysqli_connect("127.0.0.1", "root", "", "bjsfnejz");

    $sql = "select * from utilisateurs";
    $data = mysqli_query($connexion, $sql);
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>List</title>
        <style>
            * {
                font-family: 'Poppins', sans-serif;
                outline: none;
                margin: 0;
                padding: 0;
                text-transform: lowercase;
            }

            html, body {
                height: 100%;
            }

            body {
                background-color: whitesmoke;
                display: flex;
                align-items: center;
                justify-content: center;
                width: 100%;
            }

            table {
                border: 1px solid black;
                border-collapse: collapse;
                text-align: center;

                thead {
                    background-color: darkblue;
                    color: white;
                    
                    th {
                        padding .5rem 1rem;
                    }
                }

                tbody {

                    tr:nth-child(even) {
                        background-color: #c0c0c0d1

                        th {
                            padding .5rem 1rem;
                        }
                    }
                }
            }
        </style>
    </head>
    <body>
        <table>
            <thead>
                <th>N°</th>
                <th>Nom</th>
                <th>Prenom</th>
                <th>Email</th>
                <th>Date</th>
            </thead>
            <tbody>
                <?php while (mysqli_fetch_array($data)):?>
                <tr>
                    <td><?=htmlspecialchars($item['id'] ?? $item[0])?></td>
                    <td><?=htmlspecialchars($item['nom'] ?? $item[1])?></td>
                    <td><?=htmlspecialchars($item["prenom"] ?? $item[2])?></td>
                    <td><?=htmlspecialchars($item["email"] ?? $item[3])?></td>
                    <td><?=htmlspecialchars($item["date"] ?? $item[4] ?? '')?></td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </body>
</html>
    