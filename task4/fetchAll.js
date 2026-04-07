import sqlite3 from "sqlite3";
import { fetchAllUsers} from "./server.js";


( async () => {
    const db = new sqlite3.Database("../task3/database.sqlite");

    let sql = "SELECT * FROM users";
     try  {
        const users = await fetchAllUsers(db, sql);
        console.log(users);
     } catch (err) {
        console.error(err);
     } finally {
        db.close();
     }

})();