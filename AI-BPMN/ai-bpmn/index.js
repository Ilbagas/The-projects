

import fs from "fs";
import readline from "readline";
import { Ollama } from "@langchain/community/llms/ollama";
import { PromptTemplate } from "@langchain/core/prompts";
import { LLMChain } from "langchain/chains";

const rl = readline.createInterface({
  input: process.stdin,
  output: process.stdout
});

const llm = new Ollama({
  model: "llama3",                
  baseUrl: "http://localhost:11434",
  temperature: 0.2
});

const promptTemplate = new PromptTemplate({
  inputVariables: ["text"],
  template: `
Kamu adalah generator BPMN XML yang mengikuti standar BPMN 2.0 untuk bpmn.io.

ATURAN WAJIB:
1. Output HANYA XML valid, tanpa penjelasan, tanpa markdown, tanpa komentar.
2. Gunakan namespace resmi:
   xmlns="http://www.omg.org/spec/BPMN/20100524/MODEL"
   xmlns:bpmndi="http://www.omg.org/spec/BPMN/20100524/DI"
   xmlns:di="http://www.omg.org/spec/DD/20100524/DI"
   xmlns:dc="http://www.omg.org/spec/DD/20100524/DC"
3. targetNamespace = "http://bpmn.io/schema/bpmn"
4. Semua elemen proses menggunakan prefix default (tanpa "bpmn:"), kecuali DI: gunakan prefix bpmndi/di/dc.
5. Tidak boleh ada elemen/atribut dari namespace lain (camunda:, custom:, pemesanan:, dsb).
6. Sertakan BPMNDI lengkap: BPMNDiagram → BPMNPlane (bpmnElement=processId) → BPMNShape & BPMNEdge untuk SEMUA node dan flow.
7. Koordinat rapi, aliran utama horizontal kiri→kanan.
8. XML harus diawali dengan:
   <?xml version="1.0" encoding="UTF-8"?>
9. Jika ada data tambahan, taruh di <extensionElements> dengan <documentation> saja (bukan tag custom).
10. Gunakan ID konsisten dan referensi benar (sourceRef/targetRef, bpmnElement di DI, dll).

CONTOH VALID (kompleks, untuk referensi gaya & struktur DI):
<?xml version="1.0" encoding="UTF-8"?>
<definitions xmlns="http://www.omg.org/spec/BPMN/20100524/MODEL"
             xmlns:bpmndi="http://www.omg.org/spec/BPMN/20100524/DI"
             xmlns:di="http://www.omg.org/spec/DD/20100524/DI"
             xmlns:dc="http://www.omg.org/spec/DD/20100524/DC"
             targetNamespace="http://bpmn.io/schema/bpmn"
             id="Definitions_Template">

  <process id="Proc_Main" name="Universal Process" isExecutable="true">
    <laneSet id="LaneSet_1">
      <lane id="Lane_Actor1" name="Actor 1">
        <flowNodeRef>StartEvent_1</flowNodeRef>
        <flowNodeRef>Task_1</flowNodeRef>
      </lane>
      <lane id="Lane_Actor2" name="Actor 2">
        <flowNodeRef>Gateway_1</flowNodeRef>
        <flowNodeRef>Task_2</flowNodeRef>
        <flowNodeRef>SubProcess_1</flowNodeRef>
        <flowNodeRef>EndEvent_1</flowNodeRef>
      </lane>
    </laneSet>

    <!-- Events & Tasks -->
    <startEvent id="StartEvent_1" name="Start"/>
    <task id="Task_1" name="First Task"/>
    <exclusiveGateway id="Gateway_1" name="Decision"/>
    <task id="Task_2" name="Second Task"/>
    <subProcess id="SubProcess_1" name="Sub Process" triggeredByEvent="false">
      <startEvent id="Sub_Start" name="Sub Start"/>
      <task id="Sub_Task" name="Sub Task"/>
      <endEvent id="Sub_End" name="Sub End"/>
      <sequenceFlow id="Sub_Flow1" sourceRef="Sub_Start" targetRef="Sub_Task"/>
      <sequenceFlow id="Sub_Flow2" sourceRef="Sub_Task" targetRef="Sub_End"/>
    </subProcess>
    <endEvent id="EndEvent_1" name="End"/>

    <!-- Flows -->
    <sequenceFlow id="Flow_1" sourceRef="StartEvent_1" targetRef="Task_1"/>
    <sequenceFlow id="Flow_2" sourceRef="Task_1" targetRef="Gateway_1"/>
    <sequenceFlow id="Flow_3a" sourceRef="Gateway_1" targetRef="Task_2"/>
    <sequenceFlow id="Flow_3b" sourceRef="Gateway_1" targetRef="SubProcess_1"/>
    <sequenceFlow id="Flow_4" sourceRef="Task_2" targetRef="EndEvent_1"/>
    <sequenceFlow id="Flow_5" sourceRef="SubProcess_1" targetRef="EndEvent_1"/>
  </process>

  <bpmndi:BPMNDiagram id="BPMNDiagram_Template">
    <bpmndi:BPMNPlane id="BPMNPlane_Template" bpmnElement="Proc_Main">

      <!-- Shapes -->
      <bpmndi:BPMNShape id="DI_StartEvent_1" bpmnElement="StartEvent_1">
        <dc:Bounds x="120" y="160" width="36" height="36"/>
      </bpmndi:BPMNShape>
      <bpmndi:BPMNShape id="DI_Task_1" bpmnElement="Task_1">
        <dc:Bounds x="200" y="140" width="120" height="80"/>
      </bpmndi:BPMNShape>
      <bpmndi:BPMNShape id="DI_Gateway_1" bpmnElement="Gateway_1" isMarkerVisible="true">
        <dc:Bounds x="360" y="160" width="50" height="50"/>
      </bpmndi:BPMNShape>
      <bpmndi:BPMNShape id="DI_Task_2" bpmnElement="Task_2">
        <dc:Bounds x="460" y="100" width="120" height="80"/>
      </bpmndi:BPMNShape>
      <bpmndi:BPMNShape id="DI_SubProcess_1" bpmnElement="SubProcess_1" isExpanded="true">
        <dc:Bounds x="460" y="220" width="240" height="160"/>
      </bpmndi:BPMNShape>
      <bpmndi:BPMNShape id="DI_Sub_Start" bpmnElement="Sub_Start">
        <dc:Bounds x="480" y="260" width="36" height="36"/>
      </bpmndi:BPMNShape>
      <bpmndi:BPMNShape id="DI_Sub_Task" bpmnElement="Sub_Task">
        <dc:Bounds x="540" y="240" width="120" height="80"/>
      </bpmndi:BPMNShape>
      <bpmndi:BPMNShape id="DI_Sub_End" bpmnElement="Sub_End">
        <dc:Bounds x="680" y="260" width="36" height="36"/>
      </bpmndi:BPMNShape>
      <bpmndi:BPMNShape id="DI_EndEvent_1" bpmnElement="EndEvent_1">
        <dc:Bounds x="640" y="140" width="36" height="36"/>
      </bpmndi:BPMNShape>

      <!-- Edges -->
      <bpmndi:BPMNEdge id="DI_Edge_Flow_1" bpmnElement="Flow_1">
        <di:waypoint x="156" y="178"/>
        <di:waypoint x="200" y="180"/>
      </bpmndi:BPMNEdge>
      <bpmndi:BPMNEdge id="DI_Edge_Flow_2" bpmnElement="Flow_2">
        <di:waypoint x="320" y="180"/>
        <di:waypoint x="360" y="185"/>
      </bpmndi:BPMNEdge>
      <bpmndi:BPMNEdge id="DI_Edge_Flow_3a" bpmnElement="Flow_3a">
        <di:waypoint x="410" y="185"/>
        <di:waypoint x="460" y="140"/>
      </bpmndi:BPMNEdge>
      <bpmndi:BPMNEdge id="DI_Edge_Flow_3b" bpmnElement="Flow_3b">
        <di:waypoint x="410" y="210"/>
        <di:waypoint x="460" y="260"/>
      </bpmndi:BPMNEdge>
      <bpmndi:BPMNEdge id="DI_Edge_Flow_4" bpmnElement="Flow_4">
        <di:waypoint x="580" y="140"/>
        <di:waypoint x="640" y="158"/>
      </bpmndi:BPMNEdge>
      <bpmndi:BPMNEdge id="DI_Edge_Flow_5" bpmnElement="Flow_5">
        <di:waypoint x="700" y="300"/>
        <di:waypoint x="640" y="176"/>
      </bpmndi:BPMNEdge>
      <bpmndi:BPMNEdge id="DI_Edge_Sub_Flow1" bpmnElement="Sub_Flow1">
        <di:waypoint x="516" y="278"/>
        <di:waypoint x="540" y="280"/>
      </bpmndi:BPMNEdge>
      <bpmndi:BPMNEdge id="DI_Edge_Sub_Flow2" bpmnElement="Sub_Flow2">
        <di:waypoint x="660" y="280"/>
        <di:waypoint x="680" y="278"/>
      </bpmndi:BPMNEdge>

    </bpmndi:BPMNPlane>
  </bpmndi:BPMNDiagram>
</definitions>

Sekarang, buat XML BPMN baru yang memenuhi aturan di atas berdasarkan DESKRIPSI berikut.
JANGAN sertakan penjelasan. Hanya keluarkan XML:
"""
{text}
"""
`
});

const chain = new LLMChain({ llm, prompt: promptTemplate });

function normalizeBPMN(xml) {
  if (!xml) return "";

  let out = xml;

  out = out.replace(/^\s*```xml\s*|\s*```\s*$/g, "");

  out = out.replace(/<!--[\s\S]*?-->/g, "");

  out = out.replace(/<([a-zA-Z_][\w\-\.]*):([\w\-\.]+)([^>]*)>([\s\S]*?)<\/\1:\2>/g, (m, p1, p2, attrs, inner) => {

    if (["bpmndi", "di", "dc"].includes(p1)) return m;
    return `<documentation>${inner.trim()}</documentation>`;
  });

  out = out.replace(/<([a-zA-Z_][\w\-\.]*):([\w\-\.]+)([^>]*)\/>/g, (m, p1) => {
    if (["bpmndi", "di", "dc"].includes(p1)) return m;
    return `<documentation/>`;
  });

 
  if (!out.trim().startsWith('<?xml')) {
    out = `<?xml version="1.0" encoding="UTF-8"?>\n` + out.trim();
  }


  out = out.replace(
    /<definitions([^>]*)>/,
    (m, attrs) => {
      const need = [
        { k: 'xmlns="http://www.omg.org/spec/BPMN/20100524/MODEL"', re: /xmlns="http:\/\/www\.omg\.org\/spec\/BPMN\/20100524\/MODEL"/ },
        { k: 'xmlns:bpmndi="http://www.omg.org/spec/BPMN/20100524/DI"', re: /xmlns:bpmndi="http:\/\/www\.omg\.org\/spec\/BPMN\/20100524\/DI"/ },
        { k: 'xmlns:di="http://www.omg.org/spec/DD/20100524/DI"', re: /xmlns:di="http:\/\/www\.omg\.org\/spec\/DD\/20100524\/DI"/ },
        { k: 'xmlns:dc="http://www.omg.org/spec/DD/20100524/DC"', re: /xmlns:dc="http:\/\/www\.omg\.org\/spec\/DD\/20100524\/DC"/ },
        { k: 'targetNamespace="http://bpmn.io/schema/bpmn"', re: /targetNamespace="http:\/\/bpmn\.io\/schema\/bpmn"/ }
      ];
      let fixed = attrs;
      for (const { k, re } of need) {
        if (!re.test(fixed)) fixed += ` ${k}`;
      }
      return `<definitions${fixed}>`;
    }
  );

  return out.trim();
}

/** =========================
 *  6) Run
 *  ========================= */
rl.question("Masukkan deskripsi proses BPMN: ", async (userInput) => {
  console.log("⏳ Membuat BPMN...");

  try {
    const raw = await chain.call({ text: userInput });
    const result = typeof raw === "string" ? raw : (raw.text ?? "");
    const cleanXML = normalizeBPMN(result);

    // sanity check sederhana: harus ada <process> dan <bpmndi:BPMNDiagram>
    if (!/\<process[\s>]/.test(cleanXML) || !/\<bpmndi:BPMNDiagram[\s>]/.test(cleanXML)) {
      throw new Error("Output tidak lengkap (process/diagram tidak ditemukan). Coba ulangi prompt atau perbaiki deskripsi.");
    }

    fs.writeFileSync("diagram.bpmn", cleanXML, "utf8");
    console.log("✅ BPMN XML berhasil dibuat: diagram.bpmn");
  } catch (err) {
    console.error("❌ Error membuat BPMN:", err?.message || err);
  } finally {
    rl.close();
  }
});
