import fs from "fs";
import { DOMParser, XMLSerializer } from "xmldom";
import xpath from "xpath";
import ELK from "elkjs";
import prettier from "prettier";

const elk = new ELK();

async function layoutBPMN(inputFile, outputFile) {
  const xml = fs.readFileSync(inputFile, "utf-8");
  const doc = new DOMParser().parseFromString(xml, "text/xml");

  const nodes = xpath.select("//*[local-name()='BPMNShape']", doc);
  const edges = xpath.select("//*[local-name()='BPMNEdge']", doc);

  const elkGraph = {
    id: "root",
    layoutOptions: {
      "elk.algorithm": "layered",
      "elk.direction": "RIGHT",
      "elk.spacing.nodeNode": "80",
      "elk.layered.spacing.nodeNodeBetweenLayers": "80",
      "elk.layered.nodePlacement.strategy": "BRANDES_KOEPF",
      "elk.layered.crossingMinimization.strategy": "LAYER_SWEEP",
      "elk.layered.nodePlacement.bk.fixedAlignment": "BALANCED",
      "elk.edgeRouting": "ORTHOGONAL",
    },
    children: nodes.map((n) => {
      const bpmnElement = n.getAttribute("bpmnElement");
      const bounds = xpath.select1("*[local-name()='Bounds']", n);
      return {
        id: bpmnElement,
        width: parseFloat(bounds.getAttribute("width")),
        height: parseFloat(bounds.getAttribute("height")),
      };
    }),
    edges: edges.map((e) => {
      const bpmnElementId = e.getAttribute("bpmnElement");

      // cari sequenceFlow sesuai id
      const seqFlow = xpath.select1(
        `//*[local-name()='sequenceFlow' and @id='${bpmnElementId}']`,
        doc
      );

      const sourceRef = seqFlow?.getAttribute("sourceRef");
      const targetRef = seqFlow?.getAttribute("targetRef");

      return {
        id: bpmnElementId,
        sources: [sourceRef],
        targets: [targetRef],
      };
    }),
  };

  // jalankan layouting
  const newGraph = await elk.layout(elkGraph);

  // update posisi node di XML
  newGraph.children.forEach((c) => {
    const shape = xpath.select1(
      `//*[local-name()='BPMNShape' and @bpmnElement='${c.id}']`,
      doc
    );
    if (shape) {
      const bounds = xpath.select1("*[local-name()='Bounds']", shape);
      bounds.setAttribute("x", Math.round(c.x));
      bounds.setAttribute("y", Math.round(c.y));
    }
  });

  // update edges → waypoint (ambil semua bendpoints)
  newGraph.edges.forEach((edge) => {
    const eNode = xpath.select1(
      `//*[local-name()='BPMNEdge' and @bpmnElement='${edge.id}']`,
      doc
    );
    if (eNode) {
      // hapus waypoint lama
      while (eNode.firstChild) eNode.removeChild(eNode.firstChild);

      edge.sections.forEach((sec) => {
        const points = [
          sec.startPoint,
          ...(sec.bendPoints || []),
          sec.endPoint,
        ];
        points.forEach((p) => {
          const wp = doc.createElement("di:waypoint");
          wp.setAttribute("x", Math.round(p.x));
          wp.setAttribute("y", Math.round(p.y));
          eNode.appendChild(wp);
        });
      });
    }
  });

  // serialize kembali
  const newXml = new XMLSerializer().serializeToString(doc);

  // pakai html parser bawaan Prettier biar gak error
  const prettyXml = await prettier.format(newXml, { parser: "html" });

  fs.writeFileSync(outputFile, prettyXml, "utf-8");
  console.log(`✅ Layout berhasil disimpan ke ${outputFile}`);
}

// run
layoutBPMN("diagram.bpmn", "diagram_layouted.bpmn");
