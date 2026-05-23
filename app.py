import os
import re
from flask import Flask, request, jsonify
from flask_cors import CORS
import mysql.connector
from mysql.connector import pooling
from dotenv import load_dotenv

load_dotenv()

app = Flask(__name__)
CORS(app)

# ---------------------------------------------------------------------------
# Connection pool
# ---------------------------------------------------------------------------
pool = pooling.MySQLConnectionPool(
    pool_name="survey_pool",
    pool_size=5,
    host=os.getenv("DB_HOST", "localhost"),
    port=int(os.getenv("DB_PORT", 3306)),
    user=os.getenv("DB_USER", "root"),
    password=os.getenv("DB_PASSWORD", ""),
    database=os.getenv("DB_NAME", "survey_db"),
)


def get_conn():
    return pool.get_connection()


# ---------------------------------------------------------------------------
# Validation helpers
# ---------------------------------------------------------------------------
EMAIL_RE  = re.compile(r"^[^\s@]+@[^\s@]+\.[^\s@]+$")
MOBILE_RE = re.compile(r"^[\d\s\-().+]{7,20}$")


def validate(data: dict) -> list[str]:
    errors = []
    name   = (data.get("name") or "").strip()
    email  = (data.get("email") or "").strip()
    mobile = (data.get("mobile") or "").strip()

    if not name:
        errors.append("name is required")
    elif len(name) > 120:
        errors.append("name must be 120 characters or fewer")

    if not email:
        errors.append("email is required")
    elif not EMAIL_RE.match(email):
        errors.append("email is not valid")
    elif len(email) > 254:
        errors.append("email must be 254 characters or fewer")

    if not mobile:
        errors.append("mobile is required")
    elif not MOBILE_RE.match(mobile):
        errors.append("mobile must be 7–20 digits (spaces, dashes, parentheses allowed)")

    return errors


# ---------------------------------------------------------------------------
# Routes
# ---------------------------------------------------------------------------
@app.post("/api/submit")
def submit():
    data   = request.get_json(silent=True) or {}
    errors = validate(data)
    if errors:
        return jsonify({"ok": False, "errors": errors}), 400

    name   = data["name"].strip()
    email  = data["email"].strip()
    mobile = data["mobile"].strip()

    conn = get_conn()
    try:
        cur = conn.cursor()
        cur.execute(
            "INSERT INTO responses (name, email, mobile) VALUES (%s, %s, %s)",
            (name, email, mobile),
        )
        conn.commit()
        row_id = cur.lastrowid
    finally:
        conn.close()

    return jsonify({"ok": True, "id": row_id}), 201


@app.get("/api/submissions")
def submissions():
    conn = get_conn()
    try:
        cur = conn.cursor(dictionary=True)
        cur.execute(
            "SELECT id, name, email, mobile, created_at FROM responses ORDER BY created_at DESC"
        )
        rows = cur.fetchall()
    finally:
        conn.close()

    for row in rows:
        row["created_at"] = row["created_at"].isoformat()

    return jsonify({"ok": True, "data": rows})


@app.delete("/api/submissions")
def delete_all():
    conn = get_conn()
    try:
        cur = conn.cursor()
        cur.execute("DELETE FROM responses")
        conn.commit()
        deleted = cur.rowcount
    finally:
        conn.close()

    return jsonify({"ok": True, "deleted": deleted})


# ---------------------------------------------------------------------------
if __name__ == "__main__":
    app.run(debug=True, port=5000)
