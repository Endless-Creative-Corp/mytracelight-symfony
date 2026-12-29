# Changelog

## 1.0.0

First MyTraceLight release.

- Traces travel in the `mytracelight-trace` header and in `mytracelight-*` baggage members.
- Requests authenticate with `X-MyTraceLight-Auth`; `X-MyTraceLight-Rate-Limits` tells the SDK when to slow down.
- Attributes set by the SDK start with `mytracelight.`, for example `mytracelight.op` and `mytracelight.release`.
- To continue a trace, both services need a MyTraceLight SDK, or OpenTelemetry instrumentation that propagates
  W3C `traceparent`.
- `<meta name="mytracelight-trace">` hands the trace to the browser SDK.
