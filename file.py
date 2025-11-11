import paho.mqtt.client as mqtt
import json
import mysql.connector
from flask import Flask, jsonify, render_template, request
import threading

# =======================
# KONFIGURASI DATABASE
# =======================
db = mysql.connector.connect(
    host="localhost",
    user="root",
    password="1234",
    database="hidroponik"
)
cursor = db.cursor(dictionary=True)

# =======================
# KONFIGURASI MQTT (HiveMQ Public)
# =======================
broker = "broker.hivemq.com"
port = 1883
topic = "hidroponik_itenas/database"

# =======================
# CALLBACK MQTT
# =======================
def on_connect(client, userdata, flags, rc):
    if rc == 0:
        print("✅ Terhubung ke HiveMQ Public Broker!")
        client.subscribe(topic)
        print(f"📡 Subscribed ke topic: {topic}")
    else:
        print("❌ Gagal connect, kode:", rc)

def on_message(client, userdata, msg):
    try:
        payload = json.loads(msg.payload.decode())
        print(f"📩 Data diterima: {payload}")

        sql = """INSERT INTO data_sensor (device_id, suhu, humidity, lux, pump_status, timestamp, created_at)
                 VALUES (%s, %s, %s, %s, %s, %s, NOW())"""
        val = (
            payload["device_id"],
            payload["temperature"],
            payload["humidity"],
            payload["lux"],
            payload["pump_status"],
            payload["timestamp"],
        )

        cursor.execute(sql, val)
        db.commit()
        print("✅ Data disimpan ke database!")

    except Exception as e:
        print("⚠️ Error saat parsing/simpan data:", e)

# =======================
# MQTT SETUP
# =======================
client = mqtt.Client()
client.on_connect = on_connect
client.on_message = on_message

print("Menghubungkan ke HiveMQ Public Broker...")
client.connect(broker, port)

# Jalankan MQTT di background thread
threading.Thread(target=client.loop_forever, daemon=True).start()

# =======================
# FLASK WEB SERVER
# =======================
app = Flask(__name__)

@app.route("/")
def index():
    return render_template("index.html")

# === [GET] Ambil data dari database untuk ditampilkan di web ===
@app.route("/api/data", methods=["GET"])
def get_data():
    cursor.execute("SELECT * FROM data_sensor ORDER BY id DESC LIMIT 20")
    rows = cursor.fetchall()
    return jsonify(rows)

# === [POST] Terima data baru dari form web ===
@app.route("/api/add", methods=["POST"])
def add_data():
    try:
        content = request.get_json()
        sql = """INSERT INTO data_sensor (device_id, suhu, humidity, lux, pump_status, timestamp, created_at)
                 VALUES (%s, %s, %s, %s, %s, NOW(), NOW())"""
        val = (
            content.get("device_id", "ESP32"),
            content["suhu"],
            content["humidity"],
            content["lux"],
            content.get("pump_status", 0),
        )
        cursor.execute(sql, val)
        db.commit()
        return jsonify({"message": "✅ Data berhasil ditambahkan!"})
    except Exception as e:
        print("⚠️ Error:", e)
        return jsonify({"error": str(e)}), 400

# Jalankan server Flask
if __name__ == "__main__":
    print("🌐 Menjalankan web server lokal di http://127.0.0.1:5000")
    app.run(host="0.0.0.0", port=5000, debug=True)
