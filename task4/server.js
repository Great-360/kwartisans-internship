import sqlite3 from "sqlite3";


const db = new sqlite3.Database("../task3/database.sqlite");

export const fetchAllUsers = async (db, sql, params) => {
    return new Promise((resolve, reject) => {
        db.all(sql,params, (err,rows) => {
            if(err) reject(err);
            resolve(rows);
        })
    })
}