const express = require("express");
const router = express.Router();

const authMiddleware = require("../middleware/authMiddleware");
const roleMiddleware = require("../middleware/roleMiddleware");
const sessionController = require("../controllers/sessionController");

router.post("/", authMiddleware, roleMiddleware("Student"), sessionController.createSession);
router.get("/", authMiddleware, sessionController.getMySessions);
router.get("/:id", authMiddleware, sessionController.getSessionById);
router.patch("/:id/status", authMiddleware, sessionController.updateSessionStatus);

module.exports = router;
