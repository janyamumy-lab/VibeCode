const express = require('express')
const cors    = require('cors')
const fs      = require('fs')
const path    = require('path')

const app      = express()
const PORT     = 3000
const DB_FILE  = path.join(__dirname, 'data.json')

app.use(cors())
app.use(express.json())

// ---------------------------------------------------------------------------
// Helper — อ่าน / เขียนไฟล์ JSON
// ---------------------------------------------------------------------------
function readDB() {
  if (!fs.existsSync(DB_FILE)) return []
  try {
    return JSON.parse(fs.readFileSync(DB_FILE, 'utf8'))
  } catch {
    return []
  }
}

function writeDB(data) {
  fs.writeFileSync(DB_FILE, JSON.stringify(data, null, 2), 'utf8')
}

// ---------------------------------------------------------------------------
// Validation
// ---------------------------------------------------------------------------
const EMAIL_RE  = /^[^\s@]+@[^\s@]+\.[^\s@]+$/
const MOBILE_RE = /^[\d\s\-().+]{7,20}$/

function validate({ name, email, mobile }) {
  const errors = []
  if (!name  || name.trim().length === 0)   errors.push('name is required')
  if (!email || !EMAIL_RE.test(email.trim())) errors.push('email is not valid')
  if (!mobile || !MOBILE_RE.test(mobile.trim())) errors.push('mobile must be 7–20 digits')
  return errors
}

// ---------------------------------------------------------------------------
// Routes
// ---------------------------------------------------------------------------

// POST /api/submit — บันทึกข้อมูลใหม่
app.post('/api/submit', (req, res) => {
  const errors = validate(req.body)
  if (errors.length > 0) {
    return res.status(400).json({ ok: false, errors })
  }

  const { name, email, mobile } = req.body
  const entry = {
    id:         Date.now(),
    name:       name.trim(),
    email:      email.trim(),
    mobile:     mobile.trim(),
    created_at: new Date().toISOString()
  }

  const all = readDB()
  all.unshift(entry)           // เพิ่มล่าสุดไว้บนสุด
  writeDB(all)

  res.status(201).json({ ok: true, id: entry.id })
})

// GET /api/submissions — ดึงข้อมูลทั้งหมด
app.get('/api/submissions', (req, res) => {
  const all = readDB()
  res.json({ ok: true, data: all })
})

// DELETE /api/submissions — ลบข้อมูลทั้งหมด
app.delete('/api/submissions', (req, res) => {
  const count = readDB().length
  writeDB([])
  res.json({ ok: true, deleted: count })
})

// ---------------------------------------------------------------------------
app.listen(PORT, () => {
  console.log(`Server running at http://localhost:${PORT}`)
  console.log(`Data file: ${DB_FILE}`)
})
