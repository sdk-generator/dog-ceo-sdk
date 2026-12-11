# Instrucciones para agentes

Valen igual para un chat en local que para uno en la nube. Claude Code las lee a través de `CLAUDE.md`; Codex y otros agentes, directamente.

## Dónde trabajar

- **En local**, la raíz es `C:/dev/GitHub/dmorenof/sdk-generator`, con un clon de cada repositorio de la organización `sdk-generator`: generador, runtime, typed-array y los SDK. Usa el clon que ya existe. Si necesitas otro checkout, crea un worktree temporal dentro de esa raíz. Los scripts temporales, montajes de Docker, cachés y resultados de pruebas van en `C:/dev/Docker`, nunca dentro de un repositorio.
- **En la nube** solo tienes este repositorio. Si necesitas otro de la organización (por ejemplo el generador para regenerar este SDK), clónalo en una carpeta temporal fuera de este repositorio y bórralo al terminar. No dependas del ordenador del titular.
- En los dos casos, comprueba la raíz Git, los scripts y los montajes de Docker de cada repositorio antes de ejecutar comandos.

## Ramas, PRs y publicación

- Una tarea, una rama y un PR. No mezcles tareas distintas en la misma rama.
- No abras un PR que dependa de una versión aún no publicada de otro repositorio. Prepáralo y pruébalo contra su rama, y ábrelo cuando esa versión esté publicada.
- `VERSION` solo cambia para una publicación que el titular haya aprobado, con el trabajo terminado y probado. Fusionar ese cambio en `master` publica.
- No se publican versiones intermedias: una línea de trabajo, una publicación.
- Orden de publicación entre repositorios: typed-array, runtime, generador y, al final, los SDK. Nada de lo publicado depende de una rama.
- Antes de decir que algo está publicado, comprueba el tag inmutable, la GitHub Release y que el workflow terminó. Nunca muevas un tag existente.
- Al terminar, borra las ramas temporales de la tarea, locales y remotas, cuando su trabajo esté integrado o descartado expresamente. Tras un *squash merge*, confirma que el PR se integró con el último commit de la rama. Retira los worktrees con `git worktree remove` y deja cada clon en su rama estable. No toques ramas ni trabajo ajenos a la tarea.
- Borra los `.md` de trabajo (notas, revisiones, informes intermedios) que no formen parte de la documentación del proyecto.

## Autoría

- Ningún commit, PR ni documento menciona a Claude, Codex ni otra IA como autor o coautor: sin `Co-Authored-By` de IA y sin pies del tipo «Generated with».

## Este SDK

- Este repositorio es un SDK generado por `sdk-generator` a partir del contrato guardado en `contract/`. El código de `src/` no se edita a mano: se regenera con el generador.
- Lo ya decidido no se reabre si el titular no lo pide. Los cambios de diseño se hacen en el generador o en el runtime, no aquí.

## Errores en un SDK generado

- El código generado no se corrige a mano. Si un SDK falla, busca la causa primero.
- Si la causa está en el generador, se arregla el generador y se regenera el SDK.
- Si está en la especificación de la API, se corrige en el contrato guardado en el SDK y se documenta en el SDK qué error tiene la especificación original.

## Pruebas y seguimiento

- Un trabajo no está terminado hasta que está documentado: además del CHANGELOG, la documentación de uso (README y `docs/`) explica cómo se usa lo nuevo o lo que cambia, con ejemplos.
- Valida con las pruebas adecuadas, la CI y un smoke de instalación. Tras regenerar, ejecuta las pruebas del SDK antes de abrir el PR.
- Actualiza `pendientes.md`, si existe, con lo que de verdad falta, sin duplicar el CHANGELOG.

